<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chatbot;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ChatbotController extends Controller
{
    /**
     * Get workspaces owned by or accessible to the user.
     */
    private function accessibleWorkspaces(User $user): Builder
    {
        return Workspace::query()
            ->where(function ($query) use ($user) {
                $query->where('owner_id', $user->id)
                    ->orWhereHas('users', function ($users) use ($user) {
                        $users->where('users.id', $user->id);
                    });
            });
    }

    /**
     * Find a chatbot belonging to an accessible workspace.
     */
    private function findAccessibleChatbot(
        User $user,
        int $id
    ): Chatbot {
        return Chatbot::whereIn(
            'workspace_id',
            $this->accessibleWorkspaces($user)->select('id')
        )->findOrFail($id);
    }

    /**
     * POST /api/chatbots
     * Create a chatbot.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'workspace_id' => 'required|integer|exists:workspaces,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'system_prompt' => 'nullable|string',
            'welcome_message' => 'nullable|string|max:1000',
            'primary_color' => [
                'nullable',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/'
            ],
            'is_active' => 'sometimes|boolean',
            'settings' => 'nullable|array',
        ]);

        $user = $request->user();

        $workspace = $this->accessibleWorkspaces($user)
            ->findOrFail($validated['workspace_id']);

        unset($validated['workspace_id']);

        $chatbot = $workspace->chatbots()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chatbot created successfully!',
            'chatbot' => $chatbot,
        ], 201);
    }

    /**
     * GET /api/chatbots
     * List accessible chatbots.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $chatbots = Chatbot::whereIn(
            'workspace_id',
            $this->accessibleWorkspaces($user)->select('id')
        )
        ->with('workspace:id,name')
        ->latest()
        ->get();

        return response()->json([
            'success' => true,
            'chatbots' => $chatbots,
        ]);
    }

    /**
     * GET /api/chatbots/{id}
     * View a chatbot.
     */
    public function show(Request $request, int $id)
    {
        $chatbot = $this->findAccessibleChatbot(
            $request->user(),
            $id
        );

        return response()->json([
            'success' => true,
            'chatbot' => $chatbot,
        ]);
    }

    /**
     * PUT /api/chatbots/{id}
     * Update a chatbot.
     */
    public function update(Request $request, int $id)
    {
        $chatbot = $this->findAccessibleChatbot(
            $request->user(),
            $id
        );

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'system_prompt' => 'nullable|string',
            'welcome_message' => 'nullable|string|max:1000',
            'primary_color' => [
                'nullable',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/'
            ],
            'is_active' => 'sometimes|boolean',
            'settings' => 'nullable|array',
        ]);

        $chatbot->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chatbot updated successfully!',
            'chatbot' => $chatbot->fresh(),
        ]);
    }

    /**
     * DELETE /api/chatbots/{id}
     * Delete a chatbot.
     */
    public function destroy(Request $request, int $id)
    {
        $chatbot = $this->findAccessibleChatbot(
            $request->user(),
            $id
        );

        $chatbot->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chatbot deleted successfully!',
        ]);
    }
}
