<?php

namespace App\Http\Controllers;

use App\Models\InstanceGroup;
use App\Models\Instance;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InstanceGroupController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the instance groups.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $groups = InstanceGroup::with('instances')->get();

        return view('instance-groups.index', [
            'groups' => $groups
        ]);
    }

    /**
     * Show the form for creating a new instance group.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $instances = Instance::where('status', 'active')->get();
        
        return view('instance-groups.create', [
            'instances' => $instances
        ]);
    }

    /**
     * Store a newly created instance group in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:instance_groups',
            'description' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'instances' => 'nullable|array',
            'instances.*' => 'exists:instances,id'
        ]);
        
        if ($validator->fails()) {
            return redirect()->route('instance-groups.create')
                ->withErrors($validator)
                ->withInput();
        }
        
        $group = InstanceGroup::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status
        ]);
        
        if ($request->has('instances')) {
            $group->instances()->attach($request->instances);
        }
        
        return redirect()->route('instance-groups.index')
            ->with('success', 'Grupo de instâncias criado com sucesso!');
    }

    /**
     * Display the specified instance group.
     *
     * @param  \App\Models\InstanceGroup  $instanceGroup
     * @return \Illuminate\View\View
     */
    public function show(InstanceGroup $instanceGroup)
    {
        return view('instance-groups.show', [
            'group' => $instanceGroup->load('instances')
        ]);
    }

    /**
     * Show the form for editing the specified instance group.
     *
     * @param  \App\Models\InstanceGroup  $inWstanceGroup
     * @return \Illuminate\View\View
     */
    public function edit(InstanceGroup $instanceGroup)
    {
        $this->authorize('update', $instanceGroup);
        
        $instances = Instance::where('status', 'active')->get();
        $instanceIds = $instanceGroup->instances->pluck('id')->toArray();

        return view('instance-groups.edit', [
            'instances' => $instances,
            'instanceGroup' => $instanceGroup,
            'instanceIds' => $instanceIds
        ]);
    }

    /**
     * Update the specified instance group in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InstanceGroup  $instanceGroup
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, InstanceGroup $instanceGroup)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:instance_groups,name,' . $instanceGroup->id,
            'description' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'instances' => 'nullable|array',
            'instances.*' => 'exists:instances,id'
        ]);
        
        if ($validator->fails()) {
            return redirect()->route('instance-groups.edit', $instanceGroup)
                ->withErrors($validator)
                ->withInput();
        }
        
        $instanceGroup->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status
        ]);
        
        // Sync instances (remove all previous relations and add new ones)
        $instanceGroup->instances()->sync($request->instances ?? []);
        
        return redirect()->route('instance-groups.index')
            ->with('success', 'Grupo de instâncias atualizado com sucesso!');
    }

    /**
     * Remove the specified instance group from storage.
     *
     * @param  \App\Models\InstanceGroup  $instanceGroup
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(InstanceGroup $instanceGroup)
    {
        // Detach all instances before deleting to avoid orphaned pivot records
        $instanceGroup->instances()->detach();
        $instanceGroup->delete();
        
        return redirect()->route('instance-groups.index')
            ->with('success', 'Grupo de instâncias excluído com sucesso!');
    }
}
