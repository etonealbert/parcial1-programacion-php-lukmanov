# DEMO — Lukmanov Auto Group

**Alumno:** Albert Lukmanov
**Sistema:** Lukmanov Auto Group
**Propósito:** guion para grabar la demo en video o armar la galería de capturas.

---

## 1. Cómo grabar la demo (opcional pero recomendado)

- Abrir **OBS Studio**, **Xbox Game Bar** (Win + G) o cualquier screen recorder.
- Grabar entre **2 y 4 minutos** mostrando el flujo completo.
- Formato sugerido: `mp4` 1080p.
- Guardar el archivo como `demo-lukmanov-auto-group.mp4` junto a este documento.

## 2. Guion sugerido para la defensa

1. **Presentación** (15 s)
   - “Hola, soy Albert Lukmanov. Este es mi Trabajo Práctico Parcial: **Lukmanov Auto Group**, un sistema de gestión para agencia de autos en PHP orientado a objetos y MySQL.”

2. **Login**
   - Mostrar `http://localhost:8000`.
   - Ingresar con `admin@lukmanovauto.com` / `Admin1234`.
   - Remarcar: “El login usa `password_verify` y `PDO` con prepared statements.”

3. **Dashboard**
   - Mostrar las tarjetas de estadísticas: total, disponibles, reservados, vendidos y usuarios.
   - Señalar: “La cantidad de usuarios aparece solo si soy administrador.”

4. **Listado de vehículos**
   - Ir a **Vehículos**.
   - Mostrar cards + tabla.
   - Usar el **buscador** por marca y el **filtro por estado**.
   - Señalar el contador estático (`Vehiculo::getContadorVehiculos()`).

5. **Alta de vehículo**
   - Click en “Agregar vehículo”.
   - Cargar Marca, Modelo, Año, Precio, Estado.
   - Guardar y mostrar el flash verde de éxito.

6. **Edición y eliminación**
   - Editar el vehículo recién creado y cambiar su estado.
   - Eliminarlo (mostrar el `confirm()` y el mensaje final).

7. **Gestión de usuarios (solo admin)**
   - Ir a **Usuarios**.
   - Click en “Agregar empleado”.
   - Crear un empleado de prueba con contraseña de 8+ caracteres.

8. **Prueba de control de acceso**
   - Logout.
   - Ingresar como `empleado@lukmanovauto.com` / `Empleado1234`.
   - Intentar entrar manualmente a `http://localhost:8000/usuarios.php`.
   - Mostrar el mensaje: *“Acceso restringido: solo administradores.”*

9. **Acerca del sistema**
   - Abrir **Acerca** y mencionar los conceptos OOP implementados.

10. **Cierre**
    - “El código está en `src/`, totalmente orientado a objetos, con clase abstracta, herencia, interfaces y métodos estáticos. Gracias.”

## 3. Capturas sugeridas (si vas por galería)

Guardar estas capturas en `public/assets/images/` (sobrescribiendo los placeholders o con nuevos nombres):

- `cap-01-login.png` — pantalla de login
- `cap-02-dashboard.png` — dashboard con tarjetas
- `cap-03-vehiculos-grid.png` — listado cards
- `cap-04-vehiculos-tabla.png` — listado tabla
- `cap-05-vehiculo-nuevo.png` — formulario de alta
- `cap-06-vehiculo-editar.png` — formulario de edición
- `cap-07-usuarios.png` — listado de usuarios (admin)
- `cap-08-usuario-nuevo.png` — formulario de alta de empleado
- `cap-09-empleado-bloqueado.png` — empleado intentando entrar a /usuarios.php
- `cap-10-acerca.png` — página “Acerca del sistema”

La página `public/demo.php` ya arma una galería con los assets disponibles; se puede actualizar reemplazando las imágenes referenciadas.

## 4. Texto sugerido para incluir en el video

> “Demo del sistema Lukmanov Auto Group — Trabajo Práctico Parcial — Albert Lukmanov.”

## 5. Checklist final antes de entregar

- [ ] El video/capturas se ven claros.
- [ ] Se muestra el login.
- [ ] Se muestra alta, edición y eliminación de vehículos.
- [ ] Se muestra el alta de empleado.
- [ ] Se muestra el bloqueo para el empleado en `/usuarios.php`.
- [ ] Se menciona al alumno: **Albert Lukmanov**.
