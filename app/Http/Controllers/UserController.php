<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
     public function index(Request $request)
{
    // Start query
    $query = User::query();
    
    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
        });
        
        
    }
    
    // Filter by role
    if ($request->filled('role')) {
        $query->where('role', $request->role);
        
        
    }
    
    // Order and paginate
    $users = $query->orderBy('created_at', 'desc')->paginate(10);
    
    return view('admin.user-management', compact('users'));
}

    /**
     * Approve user
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return response()->json(['success' => true, 'message' => 'User approved!']);
    }

    /**
     * Reject user
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return response()->json(['success' => true, 'message' => 'User rejected!']);
    }


    public function cancel($id)
{
    $user = User::find($id);
    $user->status = 'pending';
    $user->save();
    
    return response()->json(['success' => true, 'message' => 'Reset to pending']);
}


public function suspend(User $user)
{
    try {
        // Log for debugging
        \Log::info('Suspending user', [
            'user_id' => $user->id,
            'name' => $user->name,
            'current_status' => $user->status
        ]);
        
        if ($user->status === 'approved') {
            // Update status
            $user->status = 'suspended';
            
            // Save and check if successful
            if ($user->save()) {
                \Log::info('User suspended successfully', ['user_id' => $user->id]);
                return response()->json([
                    'success' => true,
                    'message' => 'User suspended successfully'
                ]);
            } else {
                \Log::error('Failed to save user status');
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to save user status'
                ], 500);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Only approved users can be suspended. Current status: ' . $user->status
        ], 400);
        
    } catch (\Exception $e) {
        // Log the actual error
        \Log::error('Error in suspend method: ' . $e->getMessage(), [
            'error' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

public function unsuspend(User $user)
{
    try {
        if ($user->status === 'suspended') {
            $user->status = 'approved';
            $user->save();
            return response()->json(['success' => true]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'User is not suspended. Current status: ' . $user->status
        ], 400);
        
    } catch (\Exception $e) {
        \Log::error('Error in unsuspend: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

    public function destroy($id)
{
    try {
        $user = User::findOrFail($id);
        $userName = $user->name;
        $user->delete();

        return response()->json([
            'success' => true, 
            'message' => "User '$userName' deleted successfully!"
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error deleting user: ' . $e->getMessage()
        ], 500);
    }
}
}
