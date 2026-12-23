@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label" for="name">Nama Persona</label>
    <input type="text" name="name" id="name" class="form-control" maxlength="100" required
           value="{{ old('name', $persona->name) }}">
</div>

<div class="mb-3">
    <label class="form-label" for="description">Deskripsi</label>
    <input type="text" name="description" id="description" class="form-control" maxlength="255"
           value="{{ old('description', $persona->description) }}">
</div>

<div class="mb-3">
    <label class="form-label" for="system_prompt">System Prompt</label>
    <textarea name="system_prompt" id="system_prompt" rows="8" class="form-control" maxlength="5000" required>{{ old('system_prompt', $persona->system_prompt) }}</textarea>
    <small class="text-muted">Gunakan <code>@{{DOKUMEN}}</code> untuk menyisipkan dokumen sumber dari konfigurasi.</small>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label" for="default_model">Model (kosong = default)</label>
        <input type="text" name="default_model" id="default_model" class="form-control" maxlength="100"
               placeholder="{{ config('llm.chat_model') }}"
               value="{{ old('default_model', $persona->default_model) }}">
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label" for="temperature">Temperature</label>
        <input type="number" name="temperature" id="temperature" class="form-control" step="0.1" min="0" max="2" required
               value="{{ old('temperature', $persona->temperature) }}">
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label" for="top_p">Top P</label>
        <input type="number" name="top_p" id="top_p" class="form-control" step="0.05" min="0" max="1" required
               value="{{ old('top_p', $persona->top_p) }}">
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label" for="num_ctx">num_ctx</label>
        <input type="number" name="num_ctx" id="num_ctx" class="form-control" min="512" max="32768" required
               value="{{ old('num_ctx', $persona->num_ctx) }}">
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label" for="max_tokens">max_tokens</label>
        <input type="number" name="max_tokens" id="max_tokens" class="form-control" min="1"
               value="{{ old('max_tokens', $persona->max_tokens) }}">
    </div>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_default" id="is_default" value="1" class="form-check-input"
           @checked(old('is_default', $persona->is_default))>
    <label for="is_default" class="form-check-label">Jadikan persona default</label>
</div>
