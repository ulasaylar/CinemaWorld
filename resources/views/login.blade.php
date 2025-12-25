@extends('layout.main')

@section('content')
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-content">
                <div class="auth-left">
                    <div class="auth-branding">
                        <i class="fas fa-film"></i>
                        <h1>CineForum</h1>
                        <p>Sinema dünyasına hoş geldiniz</p>
                    </div>
                    
                    <div class="auth-features">
                        <div class="auth-feature">
                            <i class="fas fa-share"></i>
                            <div>
                                <h3>Fikirlerini Paylaş</h3>
                                <p>Diğer kullanıcıların fikirlerini gör.</p>
                            </div>
                        </div>
                        <div class="auth-feature">
                            <i class="fas fa-star"></i>
                            <div>
                                <h3>Filmleri Puanla</h3>
                                <p>Yıldız sistemiyle izlediğin filmleri puanla</p>
                            </div>
                        </div>
                        <div class="auth-feature">
                            <i class="fas fa-history"></i>
                            <div>
                                <h3>İzleme Listesi</h3>
                                <p>İzlediğin ve İzlemek istediğin filmlerle liste oluştur</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-right">
                    <div class="auth-tabs">
                        <button class="auth-tab active" data-tab="login">Giriş Yap</button>
                        <button class="auth-tab" data-tab="register">Kayıt Ol</button>
                    </div>

                    <div id="login" class="auth-form-container active">
                        <form 
                        class="auth-form" 
                        id="loginForm"
                        method="POST"
                        action="{{ route('login.post') }}">
                            @csrf
                            <h2 class="auth-title">Hesabınıza Giriş Yapın</h2>
                            <p class="auth-subtitle">Sinema deneyimine devam edin</p>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="login-email">
                                    <i class="fas fa-envelope"></i> E-posta Adresi
                                </label>
                                <input 
                                    type="email" 
                                    id="login-email" 
                                    class="form-control" 
                                    placeholder="ornek@email.com"
                                    name="email"
                                    required
                                >
                            </div>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="login-password">
                                    <i class="fas fa-lock"></i> Şifre
                                </label>
                                <div class="password-input">
                                    <input 
                                        type="password" 
                                        id="login-password" 
                                        class="form-control" 
                                        placeholder="••••••••"
                                        name="password"
                                        required
                                    >
                                    <button type="button" class="password-toggle">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block btn-large">
                                <i class="fas fa-sign-in-alt"></i> Giriş Yap
                            </button>
                        </form>
                    </div>

                    <div id="register" class="auth-form-container">
                        <form 
                            class="auth-form" 
                            id="registerForm" 
                            method="POST" 
                            action="{{ route('register.post') }}"
                        >
                            @csrf 
                            <h2 class="auth-title">Hesap Oluşturun</h2>
                            <p class="auth-subtitle">Hemen ücretsiz üye olun</p>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="form-row" style="padding-bottom: 1rem;">
                                <div class="form-group">
                                    <label for="register-name"><i class="fas fa-user"></i> Ad</label>
                                    <input type="text" id="register-name" class="form-control" placeholder="Adınız" required name="name" value="{{ old('name') }}">
                                </div>
                                <div class="form-group">
                                    <label for="register-surname"><i class="fas fa-user"></i> Soyad</label>
                                    <input type="text" id="register-surname" class="form-control" placeholder="Soyadınız" required name="surname" value="{{ old('surname') }}"> 
                                </div>
                            </div>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="register-email"><i class="fas fa-envelope"></i> E-posta Adresi</label>
                                <input type="email" id="register-email" class="form-control" placeholder="ornek@email.com" required name="email" value="{{ old('email') }}">
                            </div>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="register-phone"><i class="fas fa-phone"></i> Telefon Numarası</label>
                                <input type="tel" id="register-phone" class="form-control" placeholder="+90 (5XX) XXX XX XX" name="phone">
                            </div>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="register-password"><i class="fas fa-lock"></i> Şifre</label>
                                <div class="password-input">
                                    <input type="password" id="register-password" class="form-control" placeholder="En az 8 karakter" required name="password">
                                    <button type="button" class="password-toggle"><i class="fas fa-eye"></i></button>
                                </div>
                                <div class="password-strength"><div class="strength-bar"></div></div>
                            </div>

                            <div class="form-group" style="padding-bottom: 1rem;">
                                <label for="register-password-confirm"><i class="fas fa-lock"></i> Şifre Tekrar</label>
                                <div class="password-input">
                                    <input type="password" id="register-password-confirm" class="form-control" placeholder="Şifrenizi tekrar girin" required name="password_confirmation">
                                    <button type="button" class="password-toggle"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block btn-large">
                                <i class="fas fa-user-plus"></i> Kayıt Ol
                            </button>

                            </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/script.js') }}"></script>

    {{-- tab geçiş scripti --}}
    <script>
        document.querySelectorAll('.auth-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');           
                document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.auth-form-container').forEach(f => f.classList.remove('active'));                
                this.classList.add('active');
                document.getElementById(tabName).classList.add('active');
            });
        });
    </script>

    {{-- Kayıt olma scripti --}}
    <script>
        document.getElementById('registerForm')?.addEventListener('submit', function(e) {
            e.preventDefault(); 

            const form = this;
            const formData = new FormData(form);
            const formBtn = form.querySelector('button[type="submit"]');

            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-password-confirm').value;
            
            if (password !== confirmPassword) {
                alert('Hata: Şifreler eşleşmiyor!');
                return; 
            }
            
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.error-message, .alert').forEach(el => el.remove());

            formBtn.disabled = true;
            formBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...';
            
            axios.post(form.action, formData)
            .then(response => {
                const result = response.data;
                
                if (result.redirect_url) {
                    localStorage.setItem('registerSuccess', result.message);
                    window.location.href = result.redirect_url;
                }
            })
            .catch(error => {
                const response = error.response;

                if (response && response.status === 422) {
                    const errors = response.data.errors;

                    Object.values(errors).forEach(errorMessages => {
                        errorMessages.forEach(message => {
                            Toastify({
                                text: message,
                                duration: 5000,
                                gravity: "top",
                                position: "right",
                                stopOnFocus: true,
                                style: {
                                    background: "linear-gradient(to right, #ff5f6d, #ffc371)",
                                }
                            }).showToast();
                        });
                    });

                } 
                else if (response) {
                    Toastify({
                        text: 'Sunucu hatası: ' + (response.data.message || 'Lütfen daha sonra tekrar deneyin.'),
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "linear-gradient(to right, #ff5f6d, #ffc371)",
                        }
                    }).showToast();
                } 
                else {
                    Toastify({
                        text: 'Ağ hatası: Sunucuya bağlanılamadı. İnternet bağlantınızı kontrol edin.',
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "linear-gradient(to right, #ff5f6d, #ffc371)",
                        }
                    }).showToast();
                }
            })
            .finally(() => {
                formBtn.disabled = false;
                formBtn.innerHTML = '<i class="fas fa-user-plus"></i> Kayıt Ol';
            });
        });
    </script>

    {{--login scripti--}}
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            axios.post('{{ route('login.post') }}', {
                email: email,
                password: password
            })
            .then(response => {
                const result = response.data;

                if (result.success && result.message && result.redirect_url) {
                    localStorage.setItem('registerSuccess', result.message);
                    window.location.href = result.redirect_url;
                } 
                else if (!result.success && result.message) {
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        stopOnFocus: true,
                    }).showToast();
                }
            }).catch(error => {
                const response = error.response;
            });
        });
    </script>

    {{--password toggle ve password strength scripti--}}
    <script>
        document.querySelectorAll('.password-toggle').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        const passwordInput = document.getElementById('register-password');
        const strengthBar = document.querySelector('.strength-bar');

        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;

                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/[0-9]/)) strength++;
                if (password.match(/[^a-zA-Z0-9]/)) strength++;

                strengthBar.className = 'strength-bar';
                if (strength === 1) strengthBar.classList.add('weak');
                else if (strength === 2) strengthBar.classList.add('medium');
                else if (strength === 3) strengthBar.classList.add('good');
                else if (strength === 4) strengthBar.classList.add('strong');
            });
        }
    </script>

    {{-- hamburger menu--}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const navMenu = document.querySelector('.nav-menu');

            if (mobileMenuBtn && navMenu) {
                mobileMenuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    
                    navMenu.classList.toggle('active');
                    
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-bars');
                        icon.classList.toggle('fa-xmark');
                    }
                });
            }
        });
    </script>
@endsection
