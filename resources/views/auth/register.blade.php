<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - Approval App</title>

  <!-- NiceAdmin Vendor CSS -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

  <style>
    /* sedikit penyesuaian agar komponen breeze rapi di card NiceAdmin */
    .card .form-control {
      height: calc(1.5em + 0.75rem + 2px);
    }
    .input-group-text { min-width: 42px; justify-content:center; }
  </style>
</head>
<body>

<main>
  <div class="container">

    <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 col-md-7 d-flex flex-column align-items-center justify-content-center">

            <div class="d-flex justify-content-center py-4">
              <a href="{{ url('/') }}" class="logo d-flex align-items-center w-auto">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="height:40px">
                <span class="d-none d-lg-block ms-2">Approval App</span>
              </a>
            </div>

            <div class="card mb-3 w-100">
              <div class="card-body">

                <div class="pt-4 pb-2">
                  <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                  <p class="text-center small">Enter your details to register</p>
                </div>

                {{-- Errors --}}
                @if ($errors->any())
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="row g-3 needs-validation" novalidate>
                  @csrf

                  {{-- Name --}}
                  <div class="col-12">
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="form-control @error('name') is-invalid @enderror"
                        type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                  </div>

                  {{-- Email --}}
                  <div class="col-12">
                    <x-input-label for="email" :value="__('Email')" />
                    <div class="input-group has-validation">
                      <span class="input-group-text">@</span>
                      <x-text-input id="email" class="form-control @error('email') is-invalid @enderror"
                          type="email" name="email" :value="old('email')" required autocomplete="username" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                  </div>

                  {{-- Role --}}
                  <div class="col-12">
                    <x-input-label for="role" :value="__('Role')" />
                    <select id="role" name="role" required
                        class="form-select @error('role') is-invalid @enderror">
                      <option value="">-- Pilih Role --</option>
                      <option value="user"   {{ old('role')=='user' ? 'selected' : '' }}>User</option>
                      <option value="leader" {{ old('role')=='leader' ? 'selected' : '' }}>Leader</option>
                      <option value="spv"    {{ old('role')=='spv' ? 'selected' : '' }}>SPV</option>
                      <option value="manager"{{ old('role')=='manager' ? 'selected' : '' }}>Manager</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                  </div>

                  {{-- Password --}}
                  <div class="col-12">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="form-control @error('password') is-invalid @enderror"
                        type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                  </div>

                  {{-- Confirm Password --}}
                  <div class="col-12">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="form-control"
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                  </div>

                  <div class="col-12 d-flex justify-content-between align-items-center">
                    <div>
                      <a class="underline text-sm" href="{{ route('login') }}">
                          {{ __('Already registered?') }}
                      </a>
                    </div>

                    <div>
                      <x-primary-button class="btn btn-primary">
                        {{ __('Register') }}
                      </x-primary-button>
                    </div>
                  </div>

                </form>

              </div>
            </div>

            <div class="credits small text-muted">
              Designed by <a href="https://bootstrapmade.com/" target="_blank">BootstrapMade</a>
            </div>

          </div>
        </div>
      </div>
    </section>

  </div>
</main>

<!-- Vendor JS Files -->
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
