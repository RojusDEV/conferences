<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferencesController extends Controller
{
    /**
     * Display a listing of conferences.
     */
    public function index(): View
    {
        return view('conferences.index', ['conferences' => Conference::orderBy('date')->get()]);
    }

    /**
     * Display a single conference.
     */
    public function show(Conference $conference): View
    {
        return view('conferences.show', ['conference' => $conference]);
    }

    /**
     * Show the conference creation form.
     */
    public function create(): View
    {
        return view('conferences.create');
    }

    /**
     * Store a newly created conference.
     */
    public function store(ConferenceRequest $request): RedirectResponse
    {
        Conference::create($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.created'));
    }

    /**
     * Show the conference edit form.
     */
    public function edit(Conference $conference): View
    {
        return view('conferences.edit', ['conference' => $conference]);
    }

    /**
     * Update the given conference.
     */
    public function update(ConferenceRequest $request, Conference $conference): RedirectResponse
    {
        $conference->update($request->validated());

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.updated'));
    }

    /**
     * Delete the given conference.
     */
    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('status', __('conferences.messages.deleted'));
    }
}
