const calculatePasswordStrength = (password) => {
    let score = 0;

    if (password.length >= 8) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;

    return score;
}

const updatePasswordStrength = (input, containerId) => {

    const container = $('#' + containerId);

    if (!container.length) return;

    const password = input.value;

    if (password.length === 0 && containerId === 'registerStrength') {
        container.removeClass('visible');
        return;
    }

    container.addClass('visible');

    const score = calculatePasswordStrength(password);
    const bars = container.find('.strength-bars span');
    const label = container.find('.strength-label strong');
    const labelBlock = container.find('.strength-label');

    // const levels = ['Weak', 'Fair', 'Good', 'Strong'];
    const levels = [
        '<i class="bi bi-emoji-frown"></i>',
        '<i class="bi bi-emoji-astonished"></i>',
        '<i class="bi bi-emoji-smile"></i>',
        '<i class="bi bi-emoji-laughing"></i>'
    ];

    const activeColor = score <= 1
        ? '#DC2626'
        : score === 2
            ? '#D97706'
            : score === 3
                ? '#0284C7'
                : '#16A34A';

    $(bars).each(function (index) {
        $(this).css(
            'background',
            index < score ? activeColor : 'var(--border)'
        );
    });

    label.html(password.length === 0
        ? '<i class="bi bi-emoji-frown"></i>'
        : levels[Math.max(0, score - 1)]);

    labelBlock.css('color', activeColor);
}


const openSidebar = () => {
    const $sidebar = $(document).find('#sidebar');
    const $sidebarToggle = $(document).find('#sidebarToggle');
    const $sidebarBackdrop = $(document).find('#sidebarBackdrop');


    $sidebar.addClass('active');
    $sidebarBackdrop.addClass('active');
    $('body').addClass('sidebar-open');

    $sidebarToggle.attr('aria-expanded', 'true');
    $sidebarToggle.attr('aria-label', 'Close navigation menu');
}

const closeSidebar = () => {
    const $sidebar = $(document).find('#sidebar');
    const $sidebarToggle = $(document).find('#sidebarToggle');
    const $sidebarBackdrop = $(document).find('#sidebarBackdrop');


    $sidebar.removeClass('active');
    $sidebarBackdrop.removeClass('active');
    $('body').removeClass('sidebar-open');

    $sidebarToggle.attr('aria-expanded', 'false');
    $sidebarToggle.attr('aria-label', 'Open navigation menu');
}


/* =========================================
   TOAST NOTIFICATIONS
========================================= */
const toastSettings = {
    success: { icon: 'bi-check-circle-fill', duration: 7000 },
    error: { icon: 'bi-x-circle-fill', duration: 7000 },
    warning: { icon: 'bi-exclamation-triangle-fill', duration: 7000 },
    info: { icon: 'bi-info-circle-fill', duration: 7000 }
};

function showToast(type, message, duration = null) {
    const settings = toastSettings[type] || toastSettings.info;
    const timeout = duration ?? settings.duration;

    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');

    toast.className = `custom-toast ${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const icon = document.createElement('div');
    icon.className = 'toast-icon';
    icon.innerHTML = `<i class="bi ${settings.icon}"></i>`;

    const content = document.createElement('div');
    content.className = 'toast-content';

    const body = document.createElement('div');
    body.className = 'toast-message';
    body.textContent = message;

    content.appendChild(body);

    const close = document.createElement('button');
    close.className = 'toast-close';
    close.type = 'button';
    close.setAttribute('aria-label', 'Dismiss notification');
    close.innerHTML = '&times;';

    const progress = document.createElement('div');
    progress.className = 'toast-progress';

    toast.append(icon, content, close, progress);
    container.appendChild(toast);

    let timer;

    function dismiss() {
        clearTimeout(timer);
        toast.classList.add('removing');

        setTimeout(() => toast.remove(), 300);
    }

    close.addEventListener('click', dismiss);

    toast.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        progress.style.animationPlayState = 'paused';
    });

    toast.addEventListener('mouseleave', () => {
        progress.style.animationPlayState = 'running';
        timer = setTimeout(dismiss, timeout);
    });

    timer = setTimeout(dismiss, timeout);

    console.log(`the timer for : ${type}  is  : ${timeout}`);

    return { dismiss };
}
/**
 * ============================================================
 * ============================================================
 * ================== JQUERY EVENTS ===========================
 * ============================================================
 * ============================================================
 */
/* =========================================
   PASSWORD STRENGTH
========================================= */
$(document).on('input', '.password-strength-input', function () {
    const containerId = this.closest('#resetPage')
        ? 'resetStrength'
        : 'registerStrength';

    updatePasswordStrength(this, containerId);
});
/* =========================================
PASSWORD VISIBILITY
========================================= */
$(document).on('click', '.password-toggle', function () {
    const $input = $(this).parent().find('input');
    const isPassword = $input.attr('type') === 'password';

    $input.attr('type', isPassword ? 'text' : 'password');
    $(this).html(isPassword ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
});

/* =========================================
NAVIGATION
========================================= */
// Navbar scroll effect
$(window).on('scroll', function () {
    $(document).find('#mainNavbar').toggleClass('scrolled', $(this).scrollTop() > 30);
});

// Close mobile navbar after clicking a navigation link
$(document).on('click', '.navbar-nav .nav-link', function () {
    const menu = document.getElementById('navbarContent');
    const collapse = bootstrap.Collapse.getInstance(menu);

    if (collapse) {
        collapse.hide();
    }
});

$(document).on('click', '#sidebarToggle', function () {
    const $sidebar = $(document).find('#sidebar');
    if ($sidebar.hasClass('active')) {
        closeSidebar();
    } else {
        openSidebar();
    }
});

$(document).on('click', '#sidebarBackdrop', closeSidebar);

// Close after selecting a navigation link
$(document).on('click', '#sidebar a', function () {
    if ($(window).width() < 992) {
        closeSidebar();
    }
});

// Close when switching back to desktop
$(window).on('resize', function () {
    if ($(window).width() >= 992) {
        closeSidebar();
    }
});

// Close with Escape key
$(document).on('keydown', function (event) {
    if (event.key === 'Escape') {
        closeSidebar();
    }
});

/* =========================================
REGISTRATION ADDITIONAL INFO, DOCTOR SPECIFIC
========================================= */
$(document).on('change', '#registerRole', function () {
    const role = $(this).val();
    const doctorInfo = $(document).find('#doctorInfo');

    if (role === 'doctor') {
        doctorInfo.removeClass('d-none');
    } else {
        doctorInfo.addClass('d-none');
    }
});


document.querySelectorAll('.expandable-row').forEach(row => {
    const targetSelector = row.dataset.bsTarget;
    const details = document.querySelector(targetSelector);

    if (!details) return;

    const updateRow = (expanded) => {
        row.classList.toggle('expanded', expanded);
        row.setAttribute('aria-expanded', expanded);
    };

    details.addEventListener('show.bs.collapse', () => {
        updateRow(true);
    });

    details.addEventListener('hide.bs.collapse', () => {
        updateRow(false);
    });
});


// Footer year
$(document).find('#currentYear').text(new Date().getFullYear());
/**
 * ============================================================
 * ============================================================
 * ================= /JQUERY EVENTS ===========================
 * ============================================================
 * ============================================================
 */


$(document).on('click', '.commingsoon', function(e){
    e.preventDefault();
    showToast('info', 'Feature Comming Soon');
});