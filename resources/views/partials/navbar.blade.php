@auth
<!-- Topbar -->
<div class="topbar" id="topbar"
     style="display:flex;justify-content:space-between;align-items:center;padding:10px 16px;background:##D8BFA3;color:#fff;">
    
    <div class="d-flex align-items-center" style="gap:10px;">
        <button class="burger-btn btn btn-sm btn-outline-light" id="burgerBtn" style="border-radius:8px;">
            <i class="bi bi-list"></i>
        </button>
        <h5 class="m-0">Sistem Manajemen Laporan</h5>
    </div>

    <div class="user-menu position-relative" style="cursor:pointer;">
        <div class="d-flex align-items-center" id="userMenuToggle">
            <i class="bi bi-person-circle" style="font-size:1.5rem;"></i>
            <span class="ms-2">{{ Auth::user()->name }}</span>
            <i class="bi bi-caret-down-fill ms-1"></i>
        </div>

        <div class="user-dropdown"
             style="display:none;position:absolute;right:0;top:100%;background:#fff;color:#333;
                    box-shadow:0 2px 6px rgba(0,0,0,0.15);border-radius:8px;overflow:hidden;min-width:160px;">
            <a href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               style="display:block;padding:10px 14px;color:#333;text-decoration:none;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('userMenuToggle');
    const dropdown = document.querySelector('.user-dropdown');

    toggle.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', (e) => {
        if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
</script>
@endauth
