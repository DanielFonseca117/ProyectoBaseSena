@extends('home.layouts.app')

@section('title', __('ui.settings_title') . ' | Freeland')
@section('menu-ajustes', 'active')

@push('styles')
<link href="{{ asset('css/home/ajustes.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/home/ajustes.js') }}"></script>
@endpush


    <div class="container">
        <!-- Header -->

        <!-- Account Section -->
                    <div class="header-title">
                <div class="icon-container purple-bg">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1>{{ __('ui.settings_title') }}</h1>
                    <p class="subtitle">{{ __('ui.settings_subtitle') }}</p>
                </div>
            </div>

        <section class="settings-card">
            <h2>{{ __('ui.account') }}</h2>
            
            <div class="settings-item">
                <div class="item-content">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">{{ __('ui.password_title') }}</p>
                        <p class="item-description">{{ __('ui.password_description') }}</p>
                    </div>
                </div>
                <button class="btn btn-purple" onclick="openPasswordDialog()">{{ __('ui.change') }}</button>
            </div>

        </section>

        <!-- Preferences Section -->
        <section class="settings-card">
            <h2>{{ __('ui.preferences') }}</h2>
            
            <!-- Notificaciones -->
            <div class="settings-group">
                <div class="group-header">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">Notificaciones</p>
                        <p class="item-description">Controla cómo recibes notificaciones</p>
                    </div>
                </div>

                <div class="settings-subitem">
                    <label for="email-notifications">
                        <span class="item-title">Notificaciones por correo</span>
                        <p class="item-description">Recibe actualizaciones por email</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="email-notifications" @checked($user->email_notifications) onchange="toggleNotification('email_notifications', this)">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="settings-subitem">
                    <label for="push-notifications">
                        <span class="item-title">Notificaciones push</span>
                        <p class="item-description">Recibe alertas en tu navegador</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="push-notifications" @checked($user->push_notifications) onchange="toggleNotification('push_notifications', this)">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="settings-subitem">
                    <label for="marketing-notifications">
                        <span class="item-title">Comunicaciones de marketing</span>
                        <p class="item-description">Ofertas y novedades</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="marketing-notifications" @checked($user->marketing_notifications) onchange="toggleNotification('marketing_notifications', this)">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Idioma -->
            <div class="settings-group border-top">
                <div class="group-header">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="item-title">{{ __('ui.language') }}</p>
                        <p class="item-description">{{ __('ui.select_language_desc') }}</p>
                    </div>
                </div>
                
                <div class="language-select-wrapper">
                    <select id="language-select" class="language-select" onchange="changeLanguage(this)">
                        <option value="es" @selected($user->language === 'es')>Español</option>
                        <option value="en" @selected($user->language === 'en')>English</option>
                        <option value="fr" @selected($user->language === 'fr')>Français</option>
                        <option value="de" @selected($user->language === 'de')>Deutsch</option>
                        <option value="it" @selected($user->language === 'it')>Italiano</option>
                        <option value="pt" @selected($user->language === 'pt')>Português</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- Privacy Section -->
        <section class="settings-card">
            <h2>{{ __('ui.privacy_and_security') }}</h2>
            
            <div class="settings-group">
                <div class="group-header">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">Configuración de privacidad</p>
                        <p class="item-description">Controla quién puede ver tu información</p>
                    </div>
                </div>

                <div class="settings-subitem">
                    <label for="profile-visible">
                        <span class="item-title">Perfil público</span>
                        <p class="item-description">Tu perfil es visible para todos</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="profile-visible" @checked($user->profile_visible) onchange="togglePrivacy('profile_visible', this)">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="settings-subitem">
                    <label for="show-activity">
                        <span class="item-title">Mostrar actividad</span>
                        <p class="item-description">Otros pueden ver tu última conexión</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="show-activity" @checked($user->show_activity) onchange="togglePrivacy('show_activity', this)">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="settings-subitem">
                    <label for="allow-messages">
                        <span class="item-title">Permitir mensajes</span>
                        <p class="item-description">Cualquiera puede enviarte mensajes</p>
                    </label>
                    <label class="switch">
                        <input type="checkbox" id="allow-messages" @checked($user->allow_messages) onchange="togglePrivacy('allow_messages', this)">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Cerrar sesión en todos los dispositivos -->
            <div class="settings-item border-top">
                <div class="item-content">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">{{ __('ui.logout_all') }}</p>
                        <p class="item-description">{{ __('ui.logout_all_desc') }}</p>
                    </div>
                </div>
                <button class="btn btn-outline-purple" onclick="openLogoutDialog()">Cerrar sesiones</button>
            </div>
        </section>

        <!-- Legal Section -->
        <section class="settings-card">
            <h2>{{ __('ui.legal') }}</h2>
            
            <div class="settings-item">
                <div class="item-content">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">Términos y condiciones</p>
                        <p class="item-description">Lee nuestros términos de servicio</p>
                    </div>
                </div>
                <button class="btn btn-ghost-purple" onclick="openTermsDialog()">{{ __('ui.view') }}</button>
            </div>

            <div class="settings-item">
                <div class="item-content">
                    <div class="icon-container purple-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title">Política de privacidad</p>
                        <p class="item-description">Cómo protegemos tus datos</p>
                    </div>
                </div>
                <button class="btn btn-ghost-purple" onclick="openPrivacyDialog()">Ver</button>
            </div>
        </section>

        <!-- Danger Zone -->
        <section class="settings-card danger-zone">
            <div class="danger-header">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <h2>{{ __('ui.danger_zone') }}</h2>
            </div>
            
            <div class="settings-item">
                <div class="item-content">
                    <div class="icon-container danger-icon-bg">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="item-title danger-text">Eliminar cuenta</p>
                        <p class="item-description danger-description">Esta acción es permanente y no se puede deshacer</p>
                    </div>
                </div>
                <button class="btn btn-danger" onclick="openDeleteDialog()">{{ __('ui.delete_account') }}</button>
            </div>
        </section>
    </div>

    <!-- Dialogs -->
    <div id="password-dialog" class="dialog-overlay" onclick="closeDialog('password-dialog')">
        <div class="dialog" onclick="event.stopPropagation()">
            <div class="dialog-header">
                <h3>Cambiar contraseña</h3>
                <p class="dialog-description">Ingresa tu contraseña actual y elige una nueva contraseña segura.</p>
            </div>
            <form onsubmit="handlePasswordChange(event)">
                <div class="form-group">
                    <label for="current-password">{{ __('ui.current_password') }}</label>
                    <input type="password" id="current-password" class="input" required>
                </div>
                <div class="form-group">
                    <label for="new-password">{{ __('ui.new_password') }}</label>
                    <input type="password" id="new-password" class="input" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">{{ __('ui.confirm_password') }}</label>
                    <input type="password" id="confirm-password" class="input" required>
                </div>
                <div class="dialog-footer">
                    <button type="button" class="btn btn-outline" onclick="closeDialog('password-dialog')">Cancelar</button>
                    <button type="submit" class="btn btn-purple">{{ __('ui.update_password') }}</button>
                </div>
            </form>
        </div>
    </div>


    <div id="logout-dialog" class="dialog-overlay" onclick="closeDialog('logout-dialog')">
        <div class="dialog alert-dialog" onclick="event.stopPropagation()">
            <div class="dialog-header">
                <h3>{{ __('ui.logout_all_confirm_title') }}</h3>
                <p class="dialog-description">{{ __('ui.logout_all_confirm_desc') }}</p>
            </div>
            <div class="form-group">
                <label for="logout-password">Para confirmar, ingresa tu contraseña actual</label>
                <input type="password" id="logout-password" class="input" placeholder="Contraseña actual">
            </div>
            <div class="dialog-footer">
                <button class="btn btn-outline" onclick="closeDialog('logout-dialog')">Cancelar</button>
                <button class="btn btn-purple" onclick="handleLogoutAll()">{{ __('ui.logout_all') }}</button>
            </div>
        </div>
    </div>

    <div id="terms-dialog" class="dialog-overlay" onclick="closeDialog('terms-dialog')">
        <div class="dialog dialog-large" onclick="event.stopPropagation()">
            <div class="dialog-header">
                <h3>Términos y condiciones</h3>
                <p class="dialog-description">Última actualización: 21 de noviembre de 2025</p>
                <button class="dialog-close" onclick="closeDialog('terms-dialog')">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="dialog-content">
                <div class="legal-content">
                    <section>
                        <h4>1. Aceptación de los términos</h4>
                        <p>Al acceder y utilizar este servicio, aceptas estar sujeto a estos términos y condiciones. Si no estás de acuerdo con alguna parte de estos términos, no debes utilizar nuestro servicio.</p>
                    </section>
                    <section>
                        <h4>2. Uso del servicio</h4>
                        <p>Te concedemos una licencia limitada, no exclusiva e intransferible para acceder y utilizar nuestro servicio de acuerdo con estos términos. No puedes:</p>
                        <ul>
                            <li>Modificar o copiar los materiales del servicio</li>
                            <li>Usar los materiales para fines comerciales</li>
                            <li>Intentar descompilar o realizar ingeniería inversa del software</li>
                            <li>Eliminar cualquier notación de derechos de autor</li>
                        </ul>
                    </section>
                    <section>
                        <h4>3. Cuentas de usuario</h4>
                        <p>Eres responsable de mantener la confidencialidad de tu cuenta y contraseña. Aceptas la responsabilidad de todas las actividades que ocurran bajo tu cuenta.</p>
                    </section>
                    <section>
                        <h4>4. Limitación de responsabilidad</h4>
                        <p>En ningún caso seremos responsables de daños especiales, incidentales o consecuentes que resulten del uso o la imposibilidad de usar el servicio.</p>
                    </section>
                    <section>
                        <h4>5. Modificaciones</h4>
                        <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Te notificaremos sobre cambios importantes mediante un aviso en nuestro servicio.</p>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <div id="privacy-policy-dialog" class="dialog-overlay" onclick="closeDialog('privacy-policy-dialog')">
        <div class="dialog dialog-large" onclick="event.stopPropagation()">
            <div class="dialog-header">
                <h3>{{ __('privacy.title') }}</h3>
                <p class="dialog-description">{{ __('privacy.updated', ['date' => '21 de noviembre de 2025']) }}</p>
                <button class="dialog-close" onclick="closeDialog('privacy-policy-dialog')">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="dialog-content">
                <div class="legal-content">
                    @php $s = trans('privacy.sections'); @endphp
                    <section>
                        <h4>1. {{ $s[1]['title'] }}</h4>
                        <p>{{ $s[1]['title'] }}</p>
                        <ul>
                            @foreach($s[1]['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                    <section>
                        <h4>2. {{ $s[2]['title'] }}</h4>
                        <p>{{ __('privacy.sections.2.items.0') ?? $s[2]['title'] }}</p>
                        <ul>
                            @foreach($s[2]['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                    <section>
                        <h4>3. {{ $s[3]['title'] }}</h4>
                        <p>{{ $s[3]['title'] }}</p>
                        <ul>
                            @foreach($s[3]['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                    <section>
                        <h4>4. {{ $s[4]['title'] }}</h4>
                        <p>{{ $s[4]['content'] }}</p>
                    </section>
                    <section>
                        <h4>5. {{ $s[5]['title'] }}</h4>
                        <p>{{ $s[5]['content'] }}</p>
                    </section>
                    <section>
                        <h4>6. {{ $s[6]['title'] }}</h4>
                        <p>{{ $s[6]['content'] }}</p>
                    </section>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
@php
    $appUserSettings = [
        'email_notifications' => (bool) $user->email_notifications,
        'push_notifications' => (bool) $user->push_notifications,
        'marketing_notifications' => (bool) $user->marketing_notifications,
        'profile_visible' => (bool) $user->profile_visible,
        'show_activity' => (bool) $user->show_activity,
        'allow_messages' => (bool) $user->allow_messages,
        'language' => $user->language ?? 'es',
    ];
@endphp
<script>
    window.APP_USER_SETTINGS = @json($appUserSettings);
</script>
@endpush

    <div id="delete-dialog" class="dialog-overlay" onclick="closeDialog('delete-dialog')">
        <div class="dialog alert-dialog" onclick="event.stopPropagation()">
            <div class="dialog-header">
                <h3 class="danger-text">
                    <svg class="icon-inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    ¿Eliminar tu cuenta permanentemente?
                </h3>
                <p class="dialog-description">{{ __('ui.delete_account_confirm_desc') }}</p>
                <p class="dialog-description">Se eliminarán:</p>
                <ul class="danger-list">
                    <li>Tu perfil y toda tu información personal</li>
                    <li>Todas tus configuraciones y preferencias</li>
                    <li>Tu historial de actividad</li>
                    <li>Cualquier contenido que hayas creado</li>
                </ul>
            </div>
            <div class="form-group">
                <label for="confirm-delete">Para confirmar, escribe <span class="danger-text">ELIMINAR</span> en el campo de abajo:</label>
                <input type="text" id="confirm-delete" class="input" placeholder="ELIMINAR">
            </div>
            <div class="dialog-footer">
                <button class="btn btn-outline" onclick="closeDeleteDialog()">Cancelar</button>
                <button class="btn btn-danger" id="confirm-delete-btn" onclick="handleDeleteAccount()" disabled>Eliminar permanentemente</button>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container"></div>