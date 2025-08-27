<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
    <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
        <div class="nav-profile-image">
            <img src="../../../template/assets/images/faces/face1.jpg" alt="profile">
            <span class="login-status online"></span>
        </div>
        <div class="nav-profile-text d-flex flex-column">
            <span class="font-weight-bold mb-2">{{ Auth::user()->username }}</span>
            <span class="text-secondary text-small">Administrator</span>
        </div>
        <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/dashboard') }}">
        <span class="menu-title">Dashboard</span>
        <i class="mdi mdi-home menu-icon"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dokumen.lihat')}}">
        <span class="menu-title">Arsip Dokumen</span>
        <i class="mdi mdi-file-document-box menu-icon"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#kelola" aria-expanded="false" aria-controls="kelola">
            <span class="menu-title">Kelola Dokumen</span>
            <i class="menu-arrow"></i>
            <i class="mdi mdi-border-color menu-icon"></i>
        </a>
        <div class="collapse" id="kelola">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kelola.lihat') }}">Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kelola.kategori.index') }}">Kategori</a>
                </li>
            </ul>
        </div>
    </li>
    </ul>
</nav>