# NovaEventHub – API de Gestión de Eventos, Invitados y Reservaciones  
**Evidencia – Tecmilenio**  
**Autor:** Angel Barrios  

---

## 📌 Descripción del Proyecto  
NovaEventHub es una API REST desarrollada en **Laravel** que permite administrar:

- 🎫 **Eventos**  
- 🧑‍🤝‍🧑 **Invitados**  
- 📅 **Reservaciones**

La API incluye endpoints CRUD, validaciones y manejo de respuestas en formato JSON.  
Todas las pruebas se realizaron con **Postman**, y se incluyen en este documento como evidencia.

---

## 🚀 Tecnologías utilizadas
- PHP 8  
- Laravel 10  
- MySQL / MariaDB  
- Postman (para pruebas REST)

---

## 📡 Endpoints Disponibles

### ✔ Eventos (`/api/events`)
| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/events` | Lista todos los eventos |
| POST | `/api/events` | Crea un nuevo evento |
| PUT | `/api/events/{id}` | Actualiza un evento existente |
| DELETE | `/api/events/{id}` | Elimina un evento |

---

### ✔ Invitados (`/api/guests`)
| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/guests` | Lista todos los invitados |
| POST | `/api/guests` | Crea un nuevo invitado |
| DELETE | `/api/guests/{id}` | Elimina un invitado |

---

### ✔ Reservaciones (`/api/reservations`)
| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/reservations` | Lista todas las reservaciones |
| POST | `/api/reservations` | Crea una reservación |

---

## 🧪 Evidencias de Pruebas  
(Las capturas están en la carpeta del proyecto: `./capturas/`)

### 1️⃣ GET Invitados  
![GET Guests](capturas/1.png)

### 2️⃣ POST Evento creado correctamente  
![POST Event](capturas/2.png)

### 3️⃣ POST Invitado creado correctamente  
![POST Guest](capturas/3.png)

### 4️⃣ POST Reservación creada  
![POST Reservation](capturas/4.png)

### 5️⃣ GET Reservaciones  
![GET Reservations](capturas/5.png)

### 6️⃣ GET Eventos  
![GET Events](capturas/6.png)

### 7️⃣ GET Invitados actualizado  
![GET Guests Again](capturas/7.png)

### 8️⃣ PUT Actualizar Evento  
![PUT Event](capturas/8.png)

### 9️⃣ DELETE Invitado  
![DELETE Guest](capturas/9.png)

### 🔟 GET Eventos después de eliminar  
![GET Events Empty](capturas/10.png)

---

## ✅ Conclusión  
La API funciona correctamente y cumple con los requisitos de la evidencia:  
Creación, consulta, actualización y eliminación de **eventos, invitados y reservaciones**, con evidencias reales capturadas desde Postman.

---

## 📁 Estructura Sugerida de Carpetas  
```
NovaEventHub/
 ├── app/
 ├── routes/
 ├── public/
 ├── capturas/
 │     ├── 1.png
 │     ├── 2.png
 │     ├── ...
 ├── README.md
```

---

## 📌 Autor  
**Angel Barrios**  
Tecmilenio – Evidencia Final
