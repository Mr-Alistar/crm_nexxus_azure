<div id="toast-container" class="position-fixed end-0 p-4" 
     style="z-index: 9999; pointer-events: none; top: 42px;">
</div>
<style>
    .nx-toast {
        min-width: 380px;      /* Ancho mínimo para que no se vea chico */
        min-height: 70px;      /* Alto mínimo inicial */
        max-width: 450px;      /* Ancho máximo para que no ocupe toda la pantalla */
        padding: 10px 20px;
        border-radius: 12px;
        display: flex;
        align-items: flex-start; /* Alinea al inicio para mensajes largos */
        gap: 15px;
        margin-top: 12px;
        animation: nx-slideIn 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28) forwards;
        max-width: 400px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        pointer-events: auto;
        border: 1px solid rgba(0,0,0,0.05);
        backdrop-filter: blur(8px);
    }

    /* Variantes de color basadas en la imagen */
    .nx-toast-success { 
        background: #F0FDF4; 
        border-color: #DCFCE7;
        color: #166534;
    }
    .nx-toast-error { 
        background: #FEF2F2; 
        border-color: #FEE2E2;
        color: #991B1B;
    }
    .nx-toast-warning { 
        background: #FFFBEB; 
        border-color: #FEF3C7;
        color: #92400E;
    }
    .nx-toast-info { 
        background: #EFF6FF; 
        border-color: #DBEAFE;
        color: #1E40AF;
    }

    /* Icono */
    .nx-toast-icon {
        font-size: 1.2rem;
        margin-top: 2px;
    }

    /* Cuerpo del texto */
    .nx-toast-content {
        display: flex;
        flex-direction: column;
    }

    .nx-toast-title {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .nx-toast-message {
        font-size: 13px;
        opacity: 0.9;
    }

@keyframes nx-slideIn {
    /* Cambié 20px positivo por -20px para que baje desde arriba */
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
    @keyframes nx-slideOut {
        from { transform: scale(1); opacity: 1; }
        to { transform: scale(0.9); opacity: 0; }
    }

</style>

<script>
window.Toast = {
    show(message, type = 'info', duration = 5000) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const titles = {
            success: 'Operación exitosa',
            error: 'Ha ocurrido un error',
            warning: 'Atención',
            info: 'Información'
        };

        const toast = document.createElement('div');
        toast.className = `nx-toast nx-toast-${type}`;
        
        const icon = this.getIcon(type);
        
        toast.innerHTML = `
            <div class="nx-toast-icon">${icon}</div>
            <div class="nx-toast-content">
                <div class="nx-toast-title">${titles[type]}</div>
                <div class="nx-toast-message">${message}</div>
            </div>
        `;
        
        container.appendChild(toast);
        setTimeout(() => this.remove(toast), duration);
        return toast;
    },
    
    getIcon(type) {
        const icons = { 
            success: '<i class="bi bi-check-circle-fill"></i>', 
            error: '<i class="bi bi-x-circle-fill"></i>', 
            warning: '<i class="bi bi-exclamation-triangle-fill"></i>', 
            info: '<i class="bi bi-info-circle-fill"></i>' 
        };
        return icons[type] || '';
    },
    
    remove(toast) {
        if (!toast) return;
        toast.style.animation = 'nx-slideOut 0.3s ease forwards';
        toast.addEventListener('animationend', () => toast.remove());
    },

    success(msg) { return this.show(msg, 'success'); },
    error(msg) { return this.show(msg, 'error'); },
    warning(msg) { return this.show(msg, 'warning'); },
    info(msg) { return this.show(msg, 'info'); }
};
</script>

@php
    $alerts = [
        'success' => session('success'),
        'error'   => session('error'),
        'warning' => session('warning'),
        'info'    => session('info'),
    ];
@endphp

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($alerts as $type => $message)
            @if($message)
                Toast.{{ $type }}("{{ $message }}");
            @endif
        @endforeach

        @if(session('toast'))
            Toast.{{ session('toast.type') }}("{{ session('toast.message') }}");
        @endif
    });
</script>