<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditProjects extends Component
{
    use WithFileUploads;

    public Project $project;
    public $img_url = null;
    public string $title;
    public string $description;
    public string $url_git;
    public string $url_web;
    public bool $is_available;
    public array $selectedSkills = [];
    public bool $is_featured = false;

    protected $rules = [
        'title' => 'required|max:64',
        'description' => 'max:255',
        'img_url' => 'nullable|max:2048',
        'url_git' => 'nullable|url|max:255',
        'url_web' => 'nullable|url|max:255',
        'selectedSkills' => 'array',
        'selectedSkills.*' => 'exists:skills,id',
    ];

    protected $messages = [
        'title.required' => 'Campo obbligatorio',
        'title.max' => 'Massimo 64 cartteri',
        'description.max' => 'Massimo 255 cartteri',
        'img_url.max' => 'Il file deve essere grande max 2Mb',
        'url_git.url' => 'Il campo deve essere un url',
        'url_web.url' => 'Il campo deve essere un url',
        'url_git.max' => 'Massimo 255 cartteri',
        'url_web.max' => 'Massimo 255 cartteri',
    ];

    public function mount(Project $project)
    {
        abort_unless(Auth::id() === $project->user_id, 403);

        $this->project = $project;
        $this->title = $project->title;
        $this->url_git = $project->url_git ?? '';
        $this->url_web = $project->url_web ?? '';
        $this->description = $project->description;
        $this->is_available  = (bool) $project->is_available;
        $this->selectedSkills = $project->skills->pluck('id')->map(fn($id) => (string) $id)->toArray();

        if ($project->img_url) {
            $this->img_url = asset('/storage/' . $project->img_url);
        }

        $this->is_featured = (bool) $project->is_featured;

        /*  if (!Auth::user() || $project->user_id !== Auth::user()->id) {
            return $this->redirect('/');
        } */
    }

    public function submit()
    {
        abort_unless(Auth::id() === $this->project->user_id, 403);

        $this->validate();

        $url = $this->project->img_url;
        if ($this->img_url && !is_string($this->img_url)) {
            if ($this->project->img_url) {
                Storage::disk('public')->delete($this->project->img_url);
            }
            $url = $this->img_url->store('imgProj', 'public');
        }

        $this->project->update([
            'img_url' => $url,
            'title' => $this->title,
            'description' => $this->description,
            'url_git' => $this->url_git,
            'url_web' => $this->url_web,
            'is_available' => $this->is_available,
        ]);

        $this->project->skills()->sync($this->selectedSkills);

        if ($this->is_featured && ! $this->project->is_featured) {
            $this->project->markAsFeatured();
        } elseif (! $this->is_featured && $this->project->is_featured) {
            $this->project->update(['is_featured' => false]);
        }

        session()->flash('message', 'Progetto modificato con successo!');

        return $this->redirect('/admin/projects-home', navigate: true);
    }

    public function render()
    {
        $skills = Skill::all();
        $currentFeatured = Project::featured()->first();
        return view('livewire.admin.projects.edit-projects', compact('skills', 'currentFeatured'));
    }
}
