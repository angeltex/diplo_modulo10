BEGIN;
INSERT INTO nota (contenido, id_usuario) VALUES
    ('Recordar revisar el informe mensual de ventas antes del viernes.', 1),
    ('Idea para el proyecto: implementar autenticación con tokens JWT.', 1),
    ('Lista de compras: café, leche, pan integral y frutas.', 1),
    ('Reunión con el equipo de desarrollo el lunes a las 10:00 AM.', 1),
    ('Nota personal: renovar la suscripción del hosting antes del día 15.', 1);

INSERT INTO nota (contenido, id_usuario) VALUES
    ('Bug detectado en el módulo de login: validar entradas del formulario.', 2),
    ('Documentar la API REST antes de la entrega del sprint.', 2),
    ('Pendiente: actualizar dependencias del proyecto a la última versión.', 2),
    ('Revisar la configuración del firewall del servidor de producción.', 2),
    ('Cita con el dentista el miércoles a las 4:00 PM.', 2);

INSERT INTO nota (contenido, id_usuario) VALUES
    ('Preparar presentación sobre seguridad en aplicaciones web.', 3),
    ('Estudiar los tipos de ataques de inyección SQL y sus mitigaciones.', 3),
    ('Enviar el reporte de pruebas de penetración al cliente.', 3),
    ('Actualizar el plan de recuperación ante desastres.', 3),
    ('Recordatorio: backup de la base de datos cada domingo a medianoche.', 3);
	
COMMIT;