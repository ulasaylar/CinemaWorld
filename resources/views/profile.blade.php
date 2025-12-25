@extends('layout.main')

@section('content')
    <section class="profile-section">
        <div class="container">
            <div class="profile-wrapper">
                <aside class="profile-sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar-wrapper">
                            <div class="profile-avatar" id="profileAvatarDisplay">
                                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}+{{ Auth::user()->surname }}&amp;size=200&amp;background=e50914&amp;color=fff" alt="Profil Fotoğrafı" id="avatarImage">
                            </div>
                            <input type="file" id="avatarInput" accept="image/*" style="display: none;">
                        </div>
                        <h2 class="profile-name" id="displayName">{{ Auth::user()->name }}</h2>
                        <p class="profile-email" id="displayEmail">{{ Auth::user()->email }}</p>
                    </div>

                    <nav class="profile-nav">
                        <a href="javascript:void(0)" class="profile-nav-item active" data-section="info">
                            <i class="fas fa-user"></i>
                            <span>Kişisel Bilgiler</span>
                        </a>
                        <a href="javascript:void(0)" class="profile-nav-item" data-section="settings">
                            <i class="fas fa-trash-alt"></i>
                            <span>Hesabı Sil</span>
                        </a>
                        <a href="javascript:void(0)" class="profile-nav-item logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Çıkış Yap</span>
                        </a>
                    </nav>
                </aside>

                <main class="profile-main">
                    <div class="profile-content active" id="info-section">
                        <div class="profile-header">
                            <h1 class="profile-title">Kişisel Bilgiler</h1>
                        </div>

                        <div class="profile-info-card">
                            <form id="profileForm">
                                <div class="form-row">
                                    <div class="form-group" style="padding-bottom: .5rem;">
                                        <label for="firstName">
                                            <i class="fas fa-user"></i> Ad
                                        </label>
                                        <input type="text" id="firstName" class="form-control" value="{{ Auth::user()->name }}" name="name">
                                    </div>

                                    <div class="form-group" style="padding-bottom: .5rem;">
                                        <label for="lastName">
                                            <i class="fas fa-user"></i> Soyad
                                        </label>
                                        <input type="text" id="lastName" class="form-control" value="{{ Auth::user()->surname }}" name="surname">
                                    </div>
                                </div>

                                <div class="form-group" style="padding-bottom: .5rem;">
                                    <label for="email">
                                        <i class="fas fa-envelope"></i> E-posta Adresi (7 günde bir değiştirilebilir)
                                    </label>
                                    <input type="email" id="email" class="form-control" value="{{ Auth::user()->email }}"  name="email">
                                </div>

                                <div class="form-group" style="padding-bottom: .5rem;">
                                    <label for="phone">
                                        <i class="fas fa-phone"></i> Telefon Numarası (Zorunlu Değil)
                                    </label>
                                    <input type="tel" id="phone" class="form-control" value="{{ Auth::user()->phone }}" name="phone">
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Kaydet
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="profile-content" id="settings-section">
                        <div class="settings-card">
                            <div class="settings-card danger spec-border-none">
                                <div class="settings-list">
                                    <div class="setting-item">
                                        <div class="setting-info">
                                            <i class="fas fa-trash-alt"></i>
                                            <div>
                                                <h4>Hesabı Sil</h4>
                                                <p>Hesabınızı kalıcı olarak silin</p>
                                            </div>
                                        </div>
                                        <button class="btn btn-danger btn-sm">Sil</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.profile-nav-item');
            const sections = document.querySelectorAll('.profile-content');

            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (this.classList.contains('logout')) return;

                    e.preventDefault();

                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');

                    const targetSectionId = this.getAttribute('data-section');
                    
                    sections.forEach(section => {
                        section.classList.remove('active');
                        section.style.opacity = '0'; 
                        if(!section.classList.contains('active')) section.style.display = 'none';
                    });

                    const targetSection = document.getElementById(targetSectionId + '-section');
                    if (targetSection) {
                        targetSection.style.display = 'block';
                        targetSection.classList.add('active');
                        targetSection.style.opacity = '1';
                    }
                });
            });
        });
    </script>
    {{-- Profile Update Script --}}
    <script>
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('firstName').value;
            const surname = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;

            axios.post('{{ route('update.profile') }}', {
                name: name,
                surname: surname,
                email: email,
                phone: phone,
            })
            .then(response => {
                if(response.data.success) {
                    Toastify({
                        text: response.data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                    }).showToast();
                }
            })
            .catch(error => {
                Toastify({
                    text: "Bir hata oluştu. Lütfen tekrar deneyin.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                }).showToast();
            });
        });
    </script>
    {{-- Delete Account Script --}}
    <script>
        document.querySelector('.setting-item .btn-danger').addEventListener('click', function() {
            if(!confirm("Hesabınızı silmek istediğinize emin misiniz? Bu işlem geri alınamaz.")) {
                return;
            }

            axios.post('{{ route('delete.account') }}')
            .then(response => {
                if(response.data.success) {
                    Toastify({
                        text: response.data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                    }).showToast();

                    setTimeout(() => {
                        window.location.href = '{{ route('index') }}';
                    }, 500);
                }
            })
            .catch(error => {
                Toastify({
                    text: "Bir hata oluştu. Lütfen tekrar deneyin.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                }).showToast();
            });
        });
    </script>
    {{-- Logout Script --}}
    <script>
        document.querySelector('.profile-nav-item.logout').addEventListener('click', function(e) {
            e.preventDefault();

            axios.post('{{ route('logout') }}')
            .then(response => {
                window.location.href = '{{ route('index') }}';
            })
            .catch(error => {
                Toastify({
                    text: "Çıkış yaparken bir hata oluştu. Lütfen tekrar deneyin.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                }).showToast();
            });
        });
    </script>
@endsection