<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Http\Requests\StoreOptionRequest;
use App\Http\Requests\UpdateOptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class OptionController extends Controller
{
    public function show(Option $option): Response
    {
        return Inertia::render('options/Show', [
            'option' => $this->optionData($option),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('options/Create');
    }

    public function store(StoreOptionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('options', 'minio');
        }

        $option = Option::create($data);

        return redirect()->route('options.show', $option);
    }

    public function edit(Option $option): Response
    {
        return Inertia::render('options/Edit', [
            'option' => $this->optionData($option),
        ]);
    }

    public function update(UpdateOptionRequest $request, Option $option): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($option->image_path) {
                Storage::disk('minio')->delete($option->image_path);
            }
            $data['image_path'] = $request->file('image')->store('options', 'minio');
        }

        $option->update($data);

        return redirect()->route('options.show', $option);
    }

    public function destroy(Option $option): RedirectResponse
    {
        if ($option->image_path) {
            Storage::disk('minio')->delete($option->image_path);
        }
        $option->delete();

        return redirect()->route('admin.index', ['tab' => 'options']);
    }

    /** @return array<string, mixed> */
    private function optionData(Option $option): array
    {
        return [
            'id' => $option->id,
            'name' => $option->name,
            'description' => $option->description,
            'price' => $option->price,
            'image_url' => $option->image_url,
        ];
    }
}
