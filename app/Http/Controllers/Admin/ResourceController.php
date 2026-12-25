<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Config-driven admin CRUD engine. Concrete resource controllers only declare
 * their model, labels, table columns and form fields; this base handles the
 * listing, forms, validation, file uploads, and persistence generically.
 */
abstract class ResourceController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** @return array{0:string,1:string} [singular, plural] */
    abstract protected function labels(): array;

    /** Route + view key, e.g. "services". */
    abstract protected function key(): string;

    /** Columns shown in the index table. */
    abstract protected function columns(): array;

    /** Field definitions for the create/edit form. */
    abstract protected function fields(): array;

    /** Directory (public disk) for uploaded images of this resource. */
    protected function uploadDir(): string
    {
        return $this->key();
    }

    protected function query()
    {
        return $this->model()::query();
    }

    protected function orderBy($query)
    {
        $model = $this->model();
        $instance = new $model;

        if ($instance->getConnection()->getSchemaBuilder()->hasColumn($instance->getTable(), 'order')) {
            return $query->orderBy('order')->orderBy('id');
        }

        return $query->latest('id');
    }

    public function index(Request $request)
    {
        $query = $this->query();

        if ($search = $request->query('q')) {
            $first = $this->columns()[0]['key'] ?? 'id';
            $query->where($first, 'like', "%$search%");
        }

        $rows = $this->orderBy($query)->paginate(20)->withQueryString();

        return view('admin.crud.index', [
            'rows' => $rows,
            'columns' => $this->columns(),
            'labels' => $this->labels(),
            'key' => $this->key(),
        ]);
    }

    public function create()
    {
        return view('admin.crud.form', [
            'item' => new ($this->model()),
            'fields' => $this->fields(),
            'labels' => $this->labels(),
            'key' => $this->key(),
        ]);
    }

    public function store(Request $request)
    {
        $item = new ($this->model());
        $this->persist($request, $item);

        return redirect()->route("admin.{$this->key()}.index")
            ->with('success', $this->labels()[0].' created successfully.');
    }

    public function edit($id)
    {
        return view('admin.crud.form', [
            'item' => $this->model()::findOrFail($id),
            'fields' => $this->fields(),
            'labels' => $this->labels(),
            'key' => $this->key(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = $this->model()::findOrFail($id);
        $this->persist($request, $item);

        return redirect()->route("admin.{$this->key()}.index")
            ->with('success', $this->labels()[0].' updated successfully.');
    }

    public function destroy($id)
    {
        $this->model()::findOrFail($id)->delete();

        return back()->with('success', $this->labels()[0].' deleted.');
    }

    /** Toggle a boolean column (is_active / is_featured). */
    public function toggle(Request $request, $id)
    {
        $column = $request->input('column', 'is_active');
        $item = $this->model()::findOrFail($id);
        $item->update([$column => ! $item->{$column}]);

        return back()->with('success', 'Updated.');
    }

    /**
     * Validate and save an item from the request based on the field config.
     */
    protected function persist(Request $request, Model $item): void
    {
        $rules = [];
        foreach ($this->fields() as $f) {
            $rules[$f['name']] = $this->ruleFor($f, $item);
        }
        $validated = $request->validate($rules);

        $data = [];
        foreach ($this->fields() as $f) {
            $name = $f['name'];
            $type = $f['type'] ?? 'text';

            switch ($type) {
                case 'image':
                    if ($request->hasFile($name)) {
                        $data[$name] = $request->file($name)->store($this->uploadDir(), 'public');
                    }
                    break;
                case 'boolean':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'list': // textarea, one item per line -> json array
                    $data[$name] = collect(preg_split('/\r\n|\r|\n/', (string) ($validated[$name] ?? '')))
                        ->map(fn ($v) => trim($v))->filter()->values()->all();
                    break;
                case 'keyvalue': // "key: value" lines -> assoc array
                    $pairs = [];
                    foreach (preg_split('/\r\n|\r|\n/', (string) ($validated[$name] ?? '')) as $line) {
                        if (str_contains($line, ':')) {
                            [$k, $v] = explode(':', $line, 2);
                            $pairs[trim($k)] = trim($v);
                        }
                    }
                    $data[$name] = $pairs;
                    break;
                default:
                    if (array_key_exists($name, $validated)) {
                        $data[$name] = $validated[$name];
                    }
            }

            // Auto-slug from a source field when slug left blank.
            if ($name === 'slug' && empty($data['slug']) && ($source = $f['from'] ?? null)) {
                $data['slug'] = Str::slug($validated[$source] ?? $item->{$source} ?? Str::random(6));
            }
        }

        $item->fill($data)->save();
    }

    protected function ruleFor(array $f, Model $item): array
    {
        $rules = [];
        $type = $f['type'] ?? 'text';
        $required = ($f['required'] ?? false) && ! ($type === 'image' && $item->exists);

        $rules[] = $required ? 'required' : 'nullable';

        $rules[] = match ($type) {
            'image' => 'image',
            'number' => 'numeric',
            'email' => 'email',
            'url' => 'string',
            'boolean' => 'boolean',
            default => 'string',
        };

        return $rules;
    }
}
