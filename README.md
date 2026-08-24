# Catálogo Turístico El Salvador - Implementación MVC Laravel

Proyecto desarrollado para demostrar el patrón de diseño Modelo-Vista-Controlador (MVC) en Laravel consumiendo un archivo JSON como fuente de datos.

##  Instalación 

1. Clonar el repositorio:
   ```bash
   git clone [https://github.com/fernandobeteta98-collab/turismo-elsalvador.git](https://github.com/fernandobeteta98-collab/turismo-elsalvador.git)
   cd turismo-elsalvador

   Flujo del Ciclo de Vida HTTP y Arquitectura MVC
Petición HTTP / Rutas (routes/web.php): La solicitud llega al servidor web y la ruta captura la URL (ej. / o /lugar/1) redirigiéndola al método correspondiente del controlador.

Controlador (app/Http/Controllers/LugarController.php): Recibe la solicitud, interactúa con la capa del Modelo para solicitar los datos requeridos y envía la respuesta procesada hacia la Vista.

Modelo (app/Models/Lugar.php): Gestiona la lógica de datos. Accede al archivo lugares.json, decodifica la estructura de datos en PHP y abstrae las operaciones de consulta (all(), find()).

Vista (resources/views/lugares/): Utiliza el motor de plantillas Blade para renderizar dinámicamente la interfaz gráfica de usuario con los datos entregados por el Controlador.