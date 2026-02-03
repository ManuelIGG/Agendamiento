<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplos de Calendarios - AraAgrícola</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .selector {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .selector button {
            padding: 12px 24px;
            border: none;
            background: #3498db;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .selector button:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .selector button.active {
            background: #2ecc71;
        }

        .ejemplo {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .ejemplo.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .ejemplo-titulo {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2ecc71;
        }

        .dispositivo-toggle {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .dispositivo-toggle button {
            padding: 8px 16px;
            border: 2px solid #3498db;
            background: white;
            color: #3498db;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .dispositivo-toggle button.active {
            background: #3498db;
            color: white;
        }

        .vista-container {
            display: none;
        }

        .vista-container.active {
            display: block;
        }

        /* =================================
           ESTILO 1: CLÁSICO GRID
        ================================= */
        .calendario-grid-1 {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
        }

        .dia-header-1 {
            text-align: center;
            font-weight: bold;
            padding: 15px;
            background: #3498db;
            color: white;
            border-radius: 8px;
        }

        .dia-celda-1 {
            min-height: 120px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 10px;
            background: white;
            transition: all 0.3s;
            cursor: pointer;
        }

        .dia-celda-1:hover {
            border-color: #2ecc71;
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.2);
            transform: translateY(-3px);
        }

        .dia-numero-1 {
            font-weight: bold;
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .cita-1 {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 6px;
            border-radius: 5px;
            font-size: 11px;
            margin-bottom: 5px;
        }

        /* =================================
           ESTILO 2: TARJETAS MODERNAS
        ================================= */
        .calendario-lista-2 {
            display: grid;
            gap: 15px;
        }

        .dia-card-2 {
            background: white;
            border-left: 5px solid #3498db;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .dia-card-2:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .dia-card-header-2 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .dia-fecha-2 {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }

        .dia-dia-2 {
            background: #3498db;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
        }

        .citas-lista-2 {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cita-item-2 {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cita-item-2:hover {
            background: #e9ecef;
            transform: scale(1.02);
        }

        .cita-hora-2 {
            background: #2ecc71;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
        }

        .cita-info-2 {
            flex: 1;
        }

        .cita-cliente-2 {
            font-weight: bold;
            color: #2c3e50;
        }

        .cita-vendedor-2 {
            font-size: 12px;
            color: #7f8c8d;
        }

        /* =================================
           ESTILO 3: TIMELINE VERTICAL
        ================================= */
        .calendario-timeline-3 {
            position: relative;
            padding-left: 40px;
        }

        .calendario-timeline-3::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #3498db, #2ecc71);
        }

        .dia-timeline-3 {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker-3 {
            position: absolute;
            left: -33px;
            width: 30px;
            height: 30px;
            background: #2ecc71;
            border: 4px solid white;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .timeline-content-3 {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .timeline-fecha-3 {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .timeline-cita-3 {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #2ecc71;
        }

        .timeline-hora-3 {
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 5px;
        }

        /* =================================
           ESTILO 4: COMPACTO MINIMALISTA
        ================================= */
        .calendario-compacto-4 {
            display: grid;
            gap: 8px;
        }

        .dia-compacto-4 {
            background: white;
            border-radius: 10px;
            padding: 15px;
            border: 1px solid #ecf0f1;
            transition: all 0.3s;
        }

        .dia-compacto-4:hover {
            border-color: #3498db;
            box-shadow: 0 2px 10px rgba(52, 152, 219, 0.2);
        }

        .compacto-header-4 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }

        .compacto-fecha-4 {
            font-weight: bold;
            color: #2c3e50;
        }

        .compacto-badge-4 {
            background: #e74c3c;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        .compacto-citas-4 {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .compacto-cita-4 {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 6px;
            font-size: 13px;
        }

        .compacto-time-4 {
            color: #3498db;
            font-weight: bold;
            min-width: 60px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .calendario-grid-1 {
                grid-template-columns: 1fr;
            }

            .dia-header-1 {
                display: none;
            }

            .dia-celda-1 {
                min-height: auto;
            }
        }

        .leyenda {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .leyenda-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .leyenda-color {
            width: 20px;
            height: 20px;
            border-radius: 5px;
        }

        .pendiente { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .realizada { background: linear-gradient(135deg, #2ecc71, #27ae60); }
        .cancelada { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-calendar-alt"></i> Ejemplos de Calendarios</h1>
            <p style="color: #7f8c8d;">Prueba diferentes estilos y elige tu favorito</p>
        </div>

        <div class="selector">
            <button class="active" onclick="mostrarEjemplo(1)">
                <i class="fas fa-th"></i> Estilo 1: Grid Clásico
            </button>
            <button onclick="mostrarEjemplo(2)">
                <i class="fas fa-list-alt"></i> Estilo 2: Tarjetas Modernas
            </button>
            <button onclick="mostrarEjemplo(3)">
                <i class="fas fa-stream"></i> Estilo 3: Timeline Vertical
            </button>
            <button onclick="mostrarEjemplo(4)">
                <i class="fas fa-align-justify"></i> Estilo 4: Compacto Minimalista
            </button>
        </div>

        <!-- EJEMPLO 1: GRID CLÁSICO -->
        <div class="ejemplo active" id="ejemplo1">
            <h2 class="ejemplo-titulo">📅 Estilo 1: Grid Clásico</h2>
            
            <div class="dispositivo-toggle">
                <button class="active" onclick="cambiarVista(1, 'desktop')">
                    <i class="fas fa-desktop"></i> Escritorio
                </button>
                <button onclick="cambiarVista(1, 'mobile')">
                    <i class="fas fa-mobile-alt"></i> Móvil
                </button>
            </div>

            <div class="vista-container active" id="vista-desktop-1">
                <div class="calendario-grid-1">
                    <div class="dia-header-1">Dom</div>
                    <div class="dia-header-1">Lun</div>
                    <div class="dia-header-1">Mar</div>
                    <div class="dia-header-1">Mié</div>
                    <div class="dia-header-1">Jue</div>
                    <div class="dia-header-1">Vie</div>
                    <div class="dia-header-1">Sáb</div>

                    <div class="dia-celda-1">
                        <div class="dia-numero-1">15</div>
                        <div class="cita-1">09:00 - Finca El Paraíso</div>
                        <div class="cita-1">14:00 - Agrícola Los Andes</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">16</div>
                        <div class="cita-1">10:30 - Cultivos San Rafael</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">17</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">18</div>
                        <div class="cita-1">08:00 - Hacienda La Esperanza</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">19</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">20</div>
                        <div class="cita-1">15:00 - Finca Verde Valle</div>
                    </div>
                    <div class="dia-celda-1">
                        <div class="dia-numero-1">21</div>
                    </div>
                </div>
            </div>

            <div class="vista-container" id="vista-mobile-1">
                <div class="calendario-lista-2">
                    <div class="dia-card-2">
                        <div class="dia-card-header-2">
                            <div class="dia-fecha-2">15 Enero</div>
                            <div class="dia-dia-2">Domingo</div>
                        </div>
                        <div class="citas-lista-2">
                            <div class="cita-item-2">
                                <div class="cita-hora-2">09:00 AM</div>
                                <div class="cita-info-2">
                                    <div class="cita-cliente-2">Finca El Paraíso</div>
                                    <div class="cita-vendedor-2">Carlos Martínez</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="leyenda">
                <div class="leyenda-item">
                    <div class="leyenda-color pendiente"></div>
                    <span>Pendiente</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color realizada"></div>
                    <span>Realizada</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color cancelada"></div>
                    <span>Cancelada</span>
                </div>
            </div>
        </div>

        <!-- EJEMPLO 2: TARJETAS MODERNAS -->
        <div class="ejemplo" id="ejemplo2">
            <h2 class="ejemplo-titulo">🎴 Estilo 2: Tarjetas Modernas</h2>
            
            <div class="dispositivo-toggle">
                <button class="active" onclick="cambiarVista(2, 'desktop')">
                    <i class="fas fa-desktop"></i> Escritorio
                </button>
                <button onclick="cambiarVista(2, 'mobile')">
                    <i class="fas fa-mobile-alt"></i> Móvil
                </button>
            </div>

            <div class="vista-container active" id="vista-desktop-2">
                <div class="calendario-lista-2" style="grid-template-columns: repeat(2, 1fr);">
                    <div class="dia-card-2">
                        <div class="dia-card-header-2">
                            <div class="dia-fecha-2">15 Enero</div>
                            <div class="dia-dia-2">Domingo</div>
                        </div>
                        <div class="citas-lista-2">
                            <div class="cita-item-2">
                                <div class="cita-hora-2">09:00 AM</div>
                                <div class="cita-info-2">
                                    <div class="cita-cliente-2">Finca El Paraíso</div>
                                    <div class="cita-vendedor-2"><i class="fas fa-user"></i> Carlos Martínez</div>
                                </div>
                            </div>
                            <div class="cita-item-2">
                                <div class="cita-hora-2">02:00 PM</div>
                                <div class="cita-info-2">
                                    <div class="cita-cliente-2">Agrícola Los Andes</div>
                                    <div class="cita-vendedor-2"><i class="fas fa-user"></i> Carlos Martínez</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dia-card-2">
                        <div class="dia-card-header-2">
                            <div class="dia-fecha-2">16 Enero</div>
                            <div class="dia-dia-2">Lunes</div>
                        </div>
                        <div class="citas-lista-2">
                            <div class="cita-item-2">
                                <div class="cita-hora-2">10:30 AM</div>
                                <div class="cita-info-2">
                                    <div class="cita-cliente-2">Cultivos San Rafael</div>
                                    <div class="cita-vendedor-2"><i class="fas fa-user"></i> María González</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vista-container" id="vista-mobile-2">
                <div class="calendario-lista-2">
                    <div class="dia-card-2">
                        <div class="dia-card-header-2">
                            <div class="dia-fecha-2">15 Enero</div>
                            <div class="dia-dia-2">Domingo</div>
                        </div>
                        <div class="citas-lista-2">
                            <div class="cita-item-2">
                                <div class="cita-hora-2">09:00 AM</div>
                                <div class="cita-info-2">
                                    <div class="cita-cliente-2">Finca El Paraíso</div>
                                    <div class="cita-vendedor-2"><i class="fas fa-user"></i> Carlos Martínez</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="leyenda">
                <div class="leyenda-item">
                    <div class="leyenda-color pendiente"></div>
                    <span>Pendiente</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color realizada"></div>
                    <span>Realizada</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color cancelada"></div>
                    <span>Cancelada</span>
                </div>
            </div>
        </div>

        <!-- EJEMPLO 3: TIMELINE VERTICAL -->
        <div class="ejemplo" id="ejemplo3">
            <h2 class="ejemplo-titulo">📊 Estilo 3: Timeline Vertical</h2>
            
            <div class="calendario-timeline-3">
                <div class="dia-timeline-3">
                    <div class="timeline-marker-3"></div>
                    <div class="timeline-content-3">
                        <div class="timeline-fecha-3">🗓️ 15 de Enero - Domingo</div>
                        <div class="timeline-cita-3">
                            <div class="timeline-hora-3">🕘 09:00 AM</div>
                            <div><strong>Finca El Paraíso</strong></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Vendedor: Carlos Martínez</div>
                        </div>
                        <div class="timeline-cita-3">
                            <div class="timeline-hora-3">🕑 02:00 PM</div>
                            <div><strong>Agrícola Los Andes</strong></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Vendedor: Carlos Martínez</div>
                        </div>
                    </div>
                </div>

                <div class="dia-timeline-3">
                    <div class="timeline-marker-3"></div>
                    <div class="timeline-content-3">
                        <div class="timeline-fecha-3">🗓️ 16 de Enero - Lunes</div>
                        <div class="timeline-cita-3">
                            <div class="timeline-hora-3">🕥 10:30 AM</div>
                            <div><strong>Cultivos San Rafael</strong></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Vendedor: María González</div>
                        </div>
                    </div>
                </div>

                <div class="dia-timeline-3">
                    <div class="timeline-marker-3"></div>
                    <div class="timeline-content-3">
                        <div class="timeline-fecha-3">🗓️ 18 de Enero - Miércoles</div>
                        <div class="timeline-cita-3">
                            <div class="timeline-hora-3">🕗 08:00 AM</div>
                            <div><strong>Hacienda La Esperanza</strong></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Vendedor: Pedro López</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="leyenda">
                <div class="leyenda-item">
                    <div class="leyenda-color pendiente"></div>
                    <span>Pendiente</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color realizada"></div>
                    <span>Realizada</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color cancelada"></div>
                    <span>Cancelada</span>
                </div>
            </div>
        </div>

        <!-- EJEMPLO 4: COMPACTO MINIMALISTA -->
        <div class="ejemplo" id="ejemplo4">
            <h2 class="ejemplo-titulo">📋 Estilo 4: Compacto Minimalista</h2>
            
            <div class="calendario-compacto-4">
                <div class="dia-compacto-4">
                    <div class="compacto-header-4">
                        <div class="compacto-fecha-4">📅 Domingo, 15 de Enero</div>
                        <div class="compacto-badge-4">2 citas</div>
                    </div>
                    <div class="compacto-citas-4">
                        <div class="compacto-cita-4">
                            <div class="compacto-time-4">09:00</div>
                            <div>Finca El Paraíso · Carlos Martínez</div>
                        </div>
                        <div class="compacto-cita-4">
                            <div class="compacto-time-4">14:00</div>
                            <div>Agrícola Los Andes · Carlos Martínez</div>
                        </div>
                    </div>
                </div>

                <div class="dia-compacto-4">
                    <div class="compacto-header-4">
                        <div class="compacto-fecha-4">📅 Lunes, 16 de Enero</div>
                        <div class="compacto-badge-4" style="background: #f39c12;">1 cita</div>
                    </div>
                    <div class="compacto-citas-4">
                        <div class="compacto-cita-4">
                            <div class="compacto-time-4">10:30</div>
                            <div>Cultivos San Rafael · María González</div>
                        </div>
                    </div>
                </div>

                <div class="dia-compacto-4">
                    <div class="compacto-header-4">
                        <div class="compacto-fecha-4">📅 Miércoles, 18 de Enero</div>
                        <div class="compacto-badge-4" style="background: #f39c12;">1 cita</div>
                    </div>
                    <div class="compacto-citas-4">
                        <div class="compacto-cita-4">
                            <div class="compacto-time-4">08:00</div>
                            <div>Hacienda La Esperanza · Pedro López</div>
                        </div>
                    </div>
                </div>

                <div class="dia-compacto-4">
                    <div class="compacto-header-4">
                        <div class="compacto-fecha-4">📅 Viernes, 20 de Enero</div>
                        <div class="compacto-badge-4" style="background: #f39c12;">1 cita</div>
                    </div>
                    <div class="compacto-citas-4">
                        <div class="compacto-cita-4">
                            <div class="compacto-time-4">15:00</div>
                            <div>Finca Verde Valle · Ana Torres</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="leyenda">
                <div class="leyenda-item">
                    <div class="leyenda-color pendiente"></div>
                    <span>Pendiente</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color realizada"></div>
                    <span>Realizada</span>
                </div>
                <div class="leyenda-item">
                    <div class="leyenda-color cancelada"></div>
                    <span>Cancelada</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarEjemplo(num) {
            // Ocultar todos los ejemplos
            document.querySelectorAll('.ejemplo').forEach(ej => ej.classList.remove('active'));
            
            // Mostrar el seleccionado
            document.getElementById('ejemplo' + num).classList.add('active');
            
            // Actualizar botones
            document.querySelectorAll('.selector button').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }

        function cambiarVista(ejemplo, dispositivo) {
            // Ocultar todas las vistas de ese ejemplo
            document.querySelectorAll(`#ejemplo${ejemplo} .vista-container`).forEach(vista => {