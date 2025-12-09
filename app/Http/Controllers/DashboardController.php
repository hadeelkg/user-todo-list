<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * جلب كل الإحصاءات للـ Dashboard
     */
    public function statistics()
    {
        // إحصاءات المهام
        $totalTasks = Task::count();
        $completedTasks = Task::where('is_completed', 1)->count(); 
        $pendingTasks = Task::where('is_completed', 0)->count();

        // إحصاءات المستخدمين
        $totalUsers = User::count();

        return response()->json([
            'tasks' => [
                'total' => $totalTasks,
                'completed' => $completedTasks,
                'pending' => $pendingTasks,
            ],
            'users' => [
                'total' => $totalUsers,
            ]
        ]);
    } 
}
