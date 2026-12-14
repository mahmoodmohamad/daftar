<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResources;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

/**
 * Serves every JSON endpoint described in App\Support\ApiResources, so the
 * web app and a future mobile app share one contract.
 */
class ResourceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $definition = $this->definition($request);
        $model = $definition['model'];

        $perPage = min(100, max(1, $request->integer('per_page', 25)));

        $records = $model::query()
            ->ownedBy($request->user())
            ->with($definition['with'])
            ->orderBy(...$definition['order'])
            ->paginate($perPage);

        return response()->json($records);
    }

    public function store(Request $request): JsonResponse
    {
        $definition = $this->definition($request);
        $model = $definition['model'];

        $data = $this->validated($definition, $request);

        $record = $model::create($data);

        return response()->json(['data' => $record->load($definition['with'])], 201);
    }

    public function show(Request $request, string $record): JsonResponse
    {
        $definition = $this->definition($request);

        return response()->json(['data' => $this->find($definition, $request, $record)]);
    }

    public function update(Request $request, string $record): JsonResponse
    {
        $definition = $this->definition($request);
        $model = $this->find($definition, $request, $record);

        Gate::authorize('update', $model);

        $model->update($this->validated($definition, $request));

        return response()->json(['data' => $model->load($definition['with'])]);
    }

    public function destroy(Request $request, string $record): Response
    {
        $definition = $this->definition($request);
        $model = $this->find($definition, $request, $record);

        Gate::authorize('delete', $model);
        $model->delete();

        return response()->noContent();
    }

    /** @return array{model: class-string, request: class-string, with: array<int, string>, order: array{0: string, 1: string}} */
    private function definition(Request $request): array
    {
        return ApiResources::definition((string) $request->route('resource'));
    }

    /**
     * @param  array{model: class-string, request: class-string, with: array<int, string>, order: array{0: string, 1: string}}  $definition
     */
    private function find(array $definition, Request $request, string $record): Model
    {
        $model = $definition['model'];

        return $model::query()
            ->ownedBy($request->user())
            ->with($definition['with'])
            ->findOrFail($record);
    }

    /**
     * @param  array{model: class-string, request: class-string, with: array<int, string>, order: array{0: string, 1: string}}  $definition
     * @return array<string, mixed>
     */
    private function validated(array $definition, Request $request): array
    {
        $form = app($definition['request']);
        $form->setContainer(app())->setRedirector(app('redirect'));

        $data = $form->validated();

        if (isset($definition['transform'])) {
            $data = ($definition['transform'])($data);
        }

        return $data;
    }
}
