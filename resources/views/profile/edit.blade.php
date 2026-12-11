@extends(Auth::user()->role == 'admin' ? 'layout.admin' : 'layout.user')

@section('title', 'Profil')

@section('content')
    <h1 class="h3 mb-3">Profil</h1>

    @if (session('status') == 'profile-updated')
        <div class="alert alert-success">Profil berhasil diperbarui.</div>
    @endif
    @if (session('status') == 'password-updated')
        <div class="alert alert-success">Kata sandi berhasil diperbarui.</div>
    @endif

    <div class="row g-3">
        {{-- Form ubah nama dan email --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Data Profil</div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', Auth::user()->name) }}">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', Auth::user()->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form ubah kata sandi --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Ubah Kata Sandi</div>
                <div class="card-body">
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password"
                                   class="form-control @if ($errors->updatePassword->has('current_password')) is-invalid @endif">
                            @if ($errors->updatePassword->has('current_password'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="password"
                                   class="form-control @if ($errors->updatePassword->has('password')) is-invalid @endif">
                            @if ($errors->updatePassword->has('password'))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Ubah Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection