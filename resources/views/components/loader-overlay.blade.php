<div id="loader-overlay" class="loader-overlay">
    <div class="loader-content">
        <div class="spinner-grande"></div>
        <p class="loader-text">Procesando solicitud...</p>
    </div>
</div>

<style>
    .loader-overlay {
        display: none; /* Oculto por defecto */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7); /* Fondo oscuro transparente */
        z-index: 9999; /* Por encima de todo */
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .loader-content {
        text-align: center;
        color: white;
        font-family: sans-serif;
    }

    .spinner-grande {
        width: 50px;
        height: 50px;
        border: 5px solid rgba(255, 255, 255, 0.3);
        border-top: 5px solid #ffffff;
        border-radius: 50%;
        animation: spin-overlay 1s linear infinite;
        margin: 0 auto 15px;
    }

    .loader-text {
        font-size: 1.1rem;
        font-weight: 500;
    }

    @keyframes spin-overlay {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>