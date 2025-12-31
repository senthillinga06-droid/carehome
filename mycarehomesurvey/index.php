<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navigation - TechlyCare</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    /* Animated background particles */
    body::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 40% 20%, rgba(236, 72, 153, 0.08) 0%, transparent 50%);
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0); }
        33% { transform: translate(30px, -30px); }
        66% { transform: translate(-20px, 20px); }
    }

    .container {
        background: rgba(30, 41, 59, 0.8);
        backdrop-filter: blur(20px);
        padding: 60px 50px;
        border-radius: 24px;
        width: 100%;
        max-width: 500px;
        box-shadow: 
            0 20px 60px rgba(0, 0, 0, 0.5),
            0 0 0 1px rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
        z-index: 1;
        animation: slideIn 0.6s ease-out;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
        background-size: 200% 100%;
        animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    .logo { text-align: center; margin-bottom: 15px; animation: fadeIn 0.8s ease-out 0.2s both; }
    .logo-icon { font-size: 48px; margin-bottom: 10px; display: inline-block; animation: pulse 2s ease-in-out infinite; }

    @keyframes pulse { 0%,100%{ transform: scale(1);} 50%{ transform: scale(1.05);} }
    @keyframes fadeIn { from{opacity:0;transform:translateY(-10px);} to{opacity:1;transform:translateY(0);} }

    h2 {
        margin-bottom: 15px;
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
        animation: fadeIn 0.8s ease-out 0.3s both;
    }

    .subtitle {
        text-align: center;
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 40px;
        font-weight: 400;
        animation: fadeIn 0.8s ease-out 0.4s both;
    }

    .btn-group { display: flex; flex-direction: column; gap: 16px; }

    .btn {
        padding: 20px 32px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        animation: fadeInUp 0.6s ease-out both;
    }

    .btn:nth-child(1) { animation-delay: 0.5s; }
    .btn:nth-child(2) { animation-delay: 0.6s; }

    @keyframes fadeInUp { from{opacity:0;transform:translateY(20px);} to{opacity:1;transform:translateY(0);} }

    .btn-lotus { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
    .btn-lotus:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(59, 130, 246, 0.4), 0 0 0 1px rgba(59, 130, 246, 0.3); }
    .btn-lotus:active { transform: translateY(-1px); }

    .btn-dev { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
    .btn-dev:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(139, 92, 246, 0.4), 0 0 0 1px rgba(139, 92, 246, 0.3); }
    .btn-dev:active { transform: translateY(-1px); }

    .icon { font-size: 24px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); transition: transform 0.3s ease; }
    .btn:hover .icon { transform: scale(1.1) rotate(5deg); }
    .btn-text { font-weight: 600; letter-spacing: 0.3px; }

    .badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #ec4899, #f43f5e);
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce { 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-5px);} }

    .footer { text-align: center; margin-top: 30px; color: #64748b; font-size: 13px; animation: fadeIn 1s ease-out 0.7s both; }
    .footer a { color: #3b82f6; text-decoration: none; transition: color 0.3s; }
    .footer a:hover { color: #60a5fa; }

    /* Loading animation */
    .btn.loading { pointer-events: none; opacity: 0.7; }
    .btn.loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 480px) {
        .container { padding: 40px 30px; }
        h2 { font-size: 28px; margin-bottom: 10px; }
        .subtitle { font-size: 13px; margin-bottom: 30px; }
        .btn { padding: 18px 28px; font-size: 15px; }
        .logo-icon { font-size: 40px; }
    }

    /* Ripple effect */
    .ripple { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, 0.5); transform: scale(0); animation: ripple-animation 0.6s ease-out; pointer-events: none; }
    @keyframes ripple-animation { to { transform: scale(4); opacity: 0; } }
</style>
</head>
<body>

<div class="container">
    <div class="logo">
        <div class="logo-icon">💖</div>
    </div>
    <h2>TechlyCare Navigation</h2>
    <p class="subtitle">Choose your destination</p>
    
    <div class="btn-group">
        <button class="btn btn-lotus" onclick="goToLotus()">
            <span class="icon">🛡️</span>
            <span class="btn-text">Lotus Care Admin Dashboard</span>
            <span class="badge">LIVE</span>
        </button>

        <button class="btn btn-dev" onclick="goToDev()">
            <span class="icon">⚙️</span>
            <span class="btn-text">Development Process</span>
        </button>
    </div>

    <div class="footer">
        Powered by <a href="#">TechlyCare</a>
    </div>
</div>

<script>
// Only add ripple and loading on actual clicks
document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('click', function(event) {
        // Ripple effect
        const rect = button.getBoundingClientRect();
        const ripple = document.createElement('span');
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        button.appendChild(ripple);
        setTimeout(() => ripple.remove(), 600);

        // Only add loading if not already loading
        if (!button.classList.contains('loading')) {
            button.classList.add('loading');
            const btnText = button.querySelector('.btn-text');
            const originalText = btnText.textContent;
            btnText.textContent = 'Redirecting...';

            // Redirect
            let url = '';
            if (button.classList.contains('btn-lotus')) url = 'https://lotuscare.techlycare.com';
            if (button.classList.contains('btn-dev')) url = 'http://development.techlycare.com/adash.php';

            setTimeout(() => {
                window.location.href = url;
            }, 800);
        }
    });
});

// Prevent loading class persisting on back button
window.addEventListener('pageshow', event => {
    if (event.persisted) { // page restored from cache
        document.querySelectorAll('.btn').forEach(btn => {
            btn.classList.remove('loading');
            const btnText = btn.querySelector('.btn-text');
            if (btn.classList.contains('btn-lotus')) btnText.textContent = 'Lotus Care Admin Dashboard';
            if (btn.classList.contains('btn-dev')) btnText.textContent = 'Development Process';
        });
    }
});
</script>

</body>
</html>
