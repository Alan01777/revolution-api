<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use App\Models\Message;
use App\Services\EvolutionApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    protected $evolutionApiService;

    public function __construct(EvolutionApiService $evolutionApiService)
    {
        $this->evolutionApiService = $evolutionApiService;
    }

    /**
     * Exibe a lista de mensagens com filtros.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Construir a consulta base
        $query = Message::with('instance')
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->instance, function ($query, $instance) {
                return $query->where('instance_id', $instance);
            })
            ->when($request->date, function ($query, $date) {
                return $query->whereDate('created_at', $date);
            })
            ->orderBy('created_at', 'desc');

        // Obter mensagens paginadas
        $messages = $query->paginate(15);

        // Obter estatísticas rápidas
        $stats = [
            'total' => Message::count(),
            'sent' => Message::whereIn('status', ['sent', 'delivered', 'read'])->count(),
            'pending' => Message::where('status', 'pending')->count(),
            'failed' => Message::where('status', 'failed')->count(),
        ];

        // Obter todas as instâncias para o filtro
        $instances = Instance::orderBy('name')->get();

        return view('messages.index', compact('messages', 'stats', 'instances'));
    }

    /**
     * Exibe os detalhes de uma mensagem específica.
     *
     * @param  Message  $message
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $message = Message::with('instance')->findOrFail($id);
        
        return view('messages.show', compact('message'));
    }

    /**
     * Tenta reenviar uma mensagem que falhou ou está pendente.
     *
     * @param  Message  $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function retry($id)
    {
        $message = Message::findOrFail($id);
        
        if (!in_array($message->status, ['pending', 'failed'])) {
            return redirect()->back()->with('error', 'Apenas mensagens pendentes ou com falha podem ser reenviadas.');
        }
        
        // Atualizar a mensagem para pendente novamente
        $message->update([
            'status' => 'pending',
            'error_message' => null,
        ]);
        
        // Tentar enviar a mensagem
        $result = $this->evolutionApiService->sendMessage($message);
        
        if ($result) {
            return redirect()->route('messages.show', $message->id)
                ->with('success', 'Mensagem reenviada com sucesso!');
        }
        
        return redirect()->route('messages.show', $message->id)
            ->with('error', 'Falha ao reenviar mensagem: ' . ($message->error_message ?? 'Erro desconhecido'));
    }

    /**
     * Exclui uma mensagem.
     *
     * @param  Message  $message
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        
        return redirect()->route('messages.index')
            ->with('success', 'Mensagem excluída com sucesso!');
    }
    
    /**
     * Mostra relatórios e estatísticas de mensagens.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function reports(Request $request)
    {
        // Estatísticas por período (últimos 7 dias)
        $dailyStats = Message::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "sent" OR status = "delivered" OR status = "read" THEN 1 ELSE 0 END) as sent'),
                DB::raw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        // Estatísticas por instância
        $instanceStats = Message::select(
                'instance_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "sent" OR status = "delivered" OR status = "read" THEN 1 ELSE 0 END) as sent'),
                DB::raw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed')
            )
            ->with('instance:id,name,phone')
            ->groupBy('instance_id')
            ->get();
            
        return view('messages.reports', compact('dailyStats', 'instanceStats'));
    }
    
    /**
     * Exibe o painel de geração manual de mensagens.
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $instances = Instance::where('status', 'active')->orderBy('name')->get();
        return view('messages.create', compact('instances'));
    }
    
    /**
     * Armazena uma nova mensagem manualmente criada.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'instance_id' => 'required|exists:instances,id',
            'recipient_phone' => 'required|string',
            'content' => 'required|string',
            'send_now' => 'boolean',
        ]);
        
        // Criar a mensagem
        $message = Message::create([
            'instance_id' => $validated['instance_id'],
            'recipient_phone' => $validated['recipient_phone'],
            'content' => $validated['content'],
            'message_type' => 'text',
            'status' => 'pending',
            'metadata' => [
                'manually_created' => true,
                'created_at' => now()->toIso8601String(),
            ]
        ]);
        
        // Enviar imediatamente se solicitado
        if ($request->has('send_now') && $request->send_now) {
            $result = $this->evolutionApiService->sendMessage($message);
            
            if ($result) {
                return redirect()->route('messages.index')
                    ->with('success', 'Mensagem criada e enviada com sucesso!');
            } else {
                return redirect()->route('messages.show', $message->id)
                    ->with('error', 'Mensagem criada mas houve falha no envio: ' . ($message->error_message ?? 'Erro desconhecido'));
            }
        }
        
        return redirect()->route('messages.index')
            ->with('success', 'Mensagem criada com sucesso e aguardando envio.');
    }
}
