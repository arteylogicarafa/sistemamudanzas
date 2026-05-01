</div> <!-- Cierre de main-content -->
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KNZVP6RP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <footer class="footer" id="footer">
        <div class="footer-content">
            <div class="footer-left">
                <p>&copy; <?php echo date('Y'); ?> <strong>Mudanzas Pro</strong>. Todos los derechos reservados.</p>
            </div>
            
            <div class="footer-right">
                <a href="ayuda.php" class="footer-link">
                    <i class="fas fa-question-circle"></i>
                    Ayuda
                </a>
                <a href="soporte.php" class="footer-link">
                    <i class="fas fa-headset"></i>
                    Soporte
                </a>
                <a href="terminos.php" class="footer-link">
                    <i class="fas fa-file-contract"></i>
                    Términos
                </a>
            </div>
        </div>
    </footer>
    
    <style>
        .footer {
            position: fixed;
            bottom: 0;
            left: var(--sidebar-width);
            right: 0;
            background: var(--white);
            border-top: 1px solid var(--border-color);
            padding: 20px 30px;
            z-index: 50;
            transition: left 0.3s ease;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }
        
        .footer.sidebar-collapsed {
            left: 80px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
        }
        
        .footer-left p {
            font-size: 14px;
            color: var(--text-light);
            margin: 0;
        }
        
        .footer-left strong {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .footer-right {
            display: flex;
            gap: 25px;
        }
        
        .footer-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            padding: 5px 0;
        }
        
        .footer-link:hover {
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .footer-link i {
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .footer {
                left: 0;
                padding: 15px;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            
            .footer-right {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .footer-link {
                font-size: 13px;
            }
        }
    </style>
    
    <script>
        // Sincronizar el estado del footer con el sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const footer = document.getElementById('footer');
            
            if (sidebar && footer) {
                // Observar cambios en el sidebar
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.attributeName === 'class') {
                            if (sidebar.classList.contains('collapsed')) {
                                footer.classList.add('sidebar-collapsed');
                            } else {
                                footer.classList.remove('sidebar-collapsed');
                            }
                        }
                    });
                });
                
                observer.observe(sidebar, { attributes: true });
                
                // Verificar estado inicial
                if (sidebar.classList.contains('collapsed')) {
                    footer.classList.add('sidebar-collapsed');
                }
            }
        });
    </script>
</body>
</html>