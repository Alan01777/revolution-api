<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use App\Models\InstanceGroup;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Estatísticas básicas
        $stats = [
            'active_instances' => Instance::where('status', 'active')->count(),
            'active_groups' => InstanceGroup::where('status', 'active')->count(),
            'messages_today' => Message::whereDate('created_at', Carbon::today())->count(),
            'pending_jobs' => DB::table('jobs')->count(),
        ];

        // Atividade recente (últimas mensagens ou eventos)
        $recent_activity = Message::with('instance')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($message) {
                $instanceName = $message->instance ? $message->instance->name : 'N/A';
                return [
                    'message' => "Mensagem enviada pela instância {$instanceName}",
                    'time' => $message->created_at->diffForHumans(),
                ];
            });

        return view('dashboard', compact('stats', 'recent_activity'));
    }
}
