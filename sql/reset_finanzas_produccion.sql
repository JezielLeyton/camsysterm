-- ============================================================
-- CAM SYSTEM
-- Limpieza de datos financieros ficticios
--
-- CONSERVA:
--   alumnos, apoderados, profesores, personal, clases, salas,
--   especialidades, usuarios, cursos públicos, promociones,
--   configuraciones, categorías de gastos y tabla AFP.
--
-- ELIMINA:
--   pagos, cuentas, gastos, remuneraciones generadas,
--   horas/remuneraciones calculadas, tesorería y cierres mensuales.
--
-- IMPORTANTE:
--   1. Haz una copia de seguridad antes de ejecutar este archivo.
--   2. Ejecútalo solamente cuando estés listo para comenzar
--      a trabajar con información financiera real.
--   3. La tabla `afp` NO se elimina ni se modifica.
-- ============================================================

USE academia_musica;

-- Verificación visual de la base seleccionada.
SELECT DATABASE() AS base_de_datos_seleccionada;

START TRANSACTION;

-- ============================================================
-- 1. CIERRES CONTABLES MENSUALES
-- El detalle depende del encabezado del cierre.
-- ============================================================

DELETE FROM cierres_mensuales_detalle;
DELETE FROM cierres_mensuales;

-- ============================================================
-- 2. TESORERÍA
-- El historial puede referenciar movimientos y cuentas.
-- Las cuentas de Tesorería se conservan, pero quedan en saldo
-- inicial y sin movimientos ficticios.
-- ============================================================

DELETE FROM tesoreria_historial;
DELETE FROM tesoreria_movimientos;

-- Reiniciar los saldos iniciales de las cuentas financieras.
-- Si antes de producción deseas cargar saldos reales iniciales,
-- hazlo después de ejecutar este script.
UPDATE tesoreria_cuentas
SET saldo_inicial = 0;

-- ============================================================
-- 3. REMUNERACIONES
-- Se conservan profesores, personal, AFP y configuración.
-- Se eliminan cálculos, expedientes, boletas, comprobantes
-- e historiales ficticios.
-- ============================================================

DELETE FROM cierres_profesores_historial;
DELETE FROM cierres_profesores;
DELETE FROM horas_profesor_detalle;

-- ============================================================
-- 4. PAGOS Y CUENTAS DE ALUMNOS
-- Los pagos dependen de las cuentas, por eso se eliminan primero.
-- ============================================================

DELETE FROM pagos;
DELETE FROM cuentas;

-- Al dejar las cuentas en blanco, ninguna matrícula debe quedar
-- marcada como pagada por información ficticia.
UPDATE alumnos
SET matricula_pagada = 0;

-- ============================================================
-- 5. GASTOS
-- Las categorías de gastos se conservan.
-- ============================================================

DELETE FROM gastos;

COMMIT;

-- ============================================================
-- 6. REINICIAR AUTO_INCREMENT
--
-- Estos ALTER TABLE se ejecutan después del COMMIT porque MySQL
-- realiza confirmación implícita en operaciones DDL.
-- ============================================================

ALTER TABLE cierres_mensuales_detalle AUTO_INCREMENT = 1;
ALTER TABLE cierres_mensuales AUTO_INCREMENT = 1;

ALTER TABLE tesoreria_historial AUTO_INCREMENT = 1;
ALTER TABLE tesoreria_movimientos AUTO_INCREMENT = 1;

ALTER TABLE cierres_profesores_historial AUTO_INCREMENT = 1;
ALTER TABLE cierres_profesores AUTO_INCREMENT = 1;
ALTER TABLE horas_profesor_detalle AUTO_INCREMENT = 1;

ALTER TABLE pagos AUTO_INCREMENT = 1;
ALTER TABLE cuentas AUTO_INCREMENT = 1;
ALTER TABLE gastos AUTO_INCREMENT = 1;

-- ============================================================
-- 7. COMPROBACIÓN FINAL
-- Todos estos totales deberían quedar en cero.
-- ============================================================

SELECT 'pagos' AS tabla, COUNT(*) AS registros FROM pagos
UNION ALL
SELECT 'cuentas', COUNT(*) FROM cuentas
UNION ALL
SELECT 'gastos', COUNT(*) FROM gastos
UNION ALL
SELECT 'horas_profesor_detalle', COUNT(*) FROM horas_profesor_detalle
UNION ALL
SELECT 'cierres_profesores', COUNT(*) FROM cierres_profesores
UNION ALL
SELECT 'cierres_profesores_historial', COUNT(*) FROM cierres_profesores_historial
UNION ALL
SELECT 'tesoreria_movimientos', COUNT(*) FROM tesoreria_movimientos
UNION ALL
SELECT 'tesoreria_historial', COUNT(*) FROM tesoreria_historial
UNION ALL
SELECT 'cierres_mensuales', COUNT(*) FROM cierres_mensuales
UNION ALL
SELECT 'cierres_mensuales_detalle', COUNT(*) FROM cierres_mensuales_detalle;

-- Confirmación de que AFP fue conservada.
SELECT COUNT(*) AS registros_afp_conservados
FROM afp;

-- Confirmación de que las cuentas base de Tesorería se conservaron.
SELECT id, nombre, tipo, saldo_inicial, activo
FROM tesoreria_cuentas
ORDER BY orden, id;
