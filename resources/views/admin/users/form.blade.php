@csrf
@if (isset($user))
    @method('PUT')
@endif
<div class="row g-3">
    @foreach (['name' => 'Nama', 'email' => 'Email', 'no_telepon' => 'No. Telepon', 'jabatan' => 'Jabatan'] as $name => $label)
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input class="form-control" name="{{ $name }}" value="{{ old($name, $user->$name ?? '') }}" @if (in_array($name, ['name', 'email'])) required @endif>
        </div>
    @endforeach
    <div class="col-md-6">
        <label class="form-label">Role</label>
        <select class="form-select" name="role" required>
            @foreach (['admin', 'pimpinan', 'petugas'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? '') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Password {{ isset($user) ? '(kosongkan jika tetap)' : '' }}</label>
        <input type="password" class="form-control" name="password" @if (!isset($user)) required @endif>
    </div>
</div>
<button class="btn btn-primary mt-4">Simpan</button>

