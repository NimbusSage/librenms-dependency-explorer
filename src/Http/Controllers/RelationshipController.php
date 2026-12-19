<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use NimbusSage\LibrenmsDependencyExplorer\Http\Requests\RelationshipRequest;
use Illuminate\Validation\ValidationException;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipEditor;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipException;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipRepository;

final class RelationshipController
{
    public function __invoke(RelationshipRequest $request, RelationshipRepository $repository): RedirectResponse
    {
        $editor = new RelationshipEditor($repository);

        try {
            if ($request->string('action')->toString() === 'add') {
                $editor->add($request->integer('parent_id'), $request->integer('child_id'));
            } else {
                $editor->remove($request->integer('parent_id'), $request->integer('child_id'));
            }
        } catch (RelationshipException $exception) {
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }

        return back()->with('success', 'Dependency updated.');
    }
}
