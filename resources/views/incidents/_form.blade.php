{{-- Shared form for Record Incident (create) and Update Incident (edit) --}}
@if ($errors->any())
    <div class="alert alert-danger">Please correct the highlighted fields below.</div>
@endif

<div class="form-grid">
    <div class="field span-2">
        <label for="title">Incident title <span class="req">*</span></label>
        <input id="title" type="text" name="title"
               value="{{ old('title', $incident->title) }}" placeholder="e.g. Phishing email impersonating bursary office">
        @error('title') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="category_id">Category <span class="req">*</span></label>
        <select id="category_id" name="category_id">
            <option value="">-- Select category --</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected((string) old('category_id', $incident->category_id) === (string) $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="affected_asset">Affected asset <span class="req">*</span></label>
        <input id="affected_asset" type="text" name="affected_asset"
               value="{{ old('affected_asset', $incident->affected_asset) }}" placeholder="e.g. PC-FIN-07, web-srv-01">
        @error('affected_asset') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="severity">Severity <span class="req">*</span></label>
        <select id="severity" name="severity">
            <option value="">-- Select severity --</option>
            @foreach (\App\Models\Incident::SEVERITIES as $s)
                <option value="{{ $s }}" @selected(old('severity', $incident->severity) === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('severity') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status">
            @foreach (\App\Models\Incident::STATUSES as $s)
                <option value="{{ $s }}" @selected(old('status', $incident->status) === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="date_detected">Date detected <span class="req">*</span></label>
        <input id="date_detected" type="date" name="date_detected"
               value="{{ old('date_detected', optional($incident->date_detected)->format('Y-m-d')) }}">
        @error('date_detected') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="description">Description <span class="req">*</span></label>
        <textarea id="description" name="description" rows="4"
                  placeholder="What happened, how it was noticed, who is affected (at least 10 characters)">{{ old('description', $incident->description) }}</textarea>
        @error('description') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="action_taken">Action taken <span class="muted small">(optional)</span></label>
        <textarea id="action_taken" name="action_taken" rows="3"
                  placeholder="Containment or fix applied so far">{{ old('action_taken', $incident->action_taken) }}</textarea>
        @error('action_taken') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>
