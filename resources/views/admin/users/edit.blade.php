@extends('admin.layout')

@section('title', __('admin.users.edit_title'))
@section('page_title', __('admin.users.edit_page_title'))

@section('admin_content')
    <div style="max-width: 700px; margin: 0 auto;">

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <div>
                <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; color: var(--ink); margin: 0;">
                    {{ __('admin.users.edit_form_title', ['name' => $user->name]) }}
                </h3>
                <p style="color: var(--ink-3); font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                    {{ __('admin.users.edit_form_desc') }}
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                <span>{{ __('admin.users.back_to_list') }}</span>
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 1.5rem; padding: 1rem 1.25rem; border-radius: 0.75rem; background: oklch(62% 0.16 45 / 0.2); border: 1px solid var(--terracotta); color: var(--ink); font-size: 0.875rem;">
                <ul style="margin: 0; padding-inline-start: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="admin-panel" style="margin-bottom: 1.5rem;">
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="name">{{ __('admin.users.name_label') }} <span style="color: var(--terracotta);">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="username">{{ __('admin.users.username_label') }} <span style="color: var(--terracotta);">*</span></label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="form-input" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="email">{{ __('admin.users.email_label') }} <span style="color: var(--terracotta);">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="phone">{{ __('admin.users.phone_label') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="+20 100 000 0000">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" for="role">{{ __('admin.users.role_label') }} <span style="color: var(--terracotta);">*</span></label>
                    <select id="role" name="role" class="form-input" required>
                        <option value="admin" {{ old('role', $user->hasRole('admin') ? 'admin' : ($user->hasRole('super_admin') ? 'super_admin' : 'admin')) === 'admin' ? 'selected' : '' }}>
                            {{ __('admin.users.role_admin') }}
                        </option>
                        <option value="super_admin" {{ old('role', $user->hasRole('super_admin') ? 'super_admin' : 'admin') === 'super_admin' ? 'selected' : '' }}>
                            {{ __('admin.users.role_super_admin') }}
                        </option>
                    </select>
                    <p style="font-size: 0.75rem; color: var(--ink-3); margin-top: 0.35rem;">
                        {{ __('admin.users.role_hint') }}
                    </p>
                </div>

                <div class="form-row" style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="password">{{ __('admin.users.password_edit_label') }}</label>
                        <input type="password" id="password" name="password" class="form-input" minlength="8" placeholder="{{ __('admin.users.password_edit_ph') }}">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="password_confirmation">{{ __('admin.users.password_confirm_label') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" minlength="8" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <span>{{ __('admin.users.cancel') }}</span>
                </a>
                <button type="submit" class="btn btn-primary">
                    <span>{{ __('admin.users.update_btn') }}</span>
                </button>
            </div>
        </form>

    </div>
@endsection
