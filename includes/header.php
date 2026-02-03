<?php
require_once __DIR__ . '/funciones.php';
validarSesion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo NOMBRE_SISTEMA; ?></title>
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>estilos-generales.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>dashboard.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>calendario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    /* Estilos adicionales para el módulo de citas */

/* Grid de detalles */
.detalle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .detalle-grid {
        grid-template-columns: 1fr;
    }
}

.card.full-width {
    grid-column: 1 / -1;
}

/* Items de detalle */
.detalle-item {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.detalle-item:last-child {
    border-bottom: none;
}

.detalle-item strong {
    color: #333;
    min-width: 150px;
    font-weight: 600;
}

/* Badges de estado */
.badge {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 0.85em;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-pendiente {
    background-color: #ffc107;
    color: #000;
}

.badge-realizada {
    background-color: #28a745;
    color: #fff;
}

.badge-cancelada {
    background-color: #dc3545;
    color: #fff;
}

.badge-info {
    background-color: #17a2b8;
    color: #fff;
}

.badge-success {
    background-color: #28a745;
    color: #fff;
}

.badge-danger {
    background-color: #dc3545;
    color: #fff;
}

/* Acciones rápidas */
.acciones-rapidas {
    margin-top: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Estado de ubicación */
#estadoUbicacion {
    margin-top: 15px;
    padding: 10px;
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Botones */
.btn-sm {
    padding: 5px 10px;
    font-size: 0.875rem;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
    color: #fff;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

.btn-success:disabled {
    background-color: #94d3a2;
    border-color: #94d3a2;
    cursor: not-allowed;
}

/* Mapa */
#mapa {
    height: 300px;
    margin-top: 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Spinner de carga */
.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Alertas de sesión */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.alert-error,
.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

/* Responsive */
@media (max-width: 576px) {
    .detalle-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .detalle-item strong {
        margin-bottom: 5px;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .page-header > div {
        margin-top: 10px;
    }
}
</style>
<body>
