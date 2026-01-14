<style>
    @keyframes slideInLeft {
        from { transform: translateX(-100%); }
        to { transform: translateX(0%); }
    }

    .animate-slideInLeft {
        animation: slideInLeft 3s ease-out forwards;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); }
        to { transform: translateX(0%); }
    }

    .animate-slideInRight {
        animation: slideInRight 3s ease-out forwards;
    }

    @keyframes slideDownToast {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 50;
        animation: slideDownToast 0.3s ease-out forwards;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .toast.error {
        background-color: #ef4444;
    }

    .toast.success {
        background-color: #10b981;
    }

    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    .toast.fade-out {
        animation: fadeOut 0.5s ease-out forwards;
    }
</style>

<?php if (isset($validacoes) && sizeof($validacoes) > 0): ?>
    <div class="toast error">
        <strong>Erro na validação:</strong>
        <ul class="mt-2 list-disc list-inside">
            <?php foreach ($validacoes as $erro): ?>
                <li><?php echo htmlspecialchars($erro); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="w-full flex flex-col xl:flex-row items-start gap-6 lg:gap-10 mt-12 xl:mt-30">
    <?php require 'components/about.php'; ?>
    <?php require 'components/form.php'; ?>
</div>