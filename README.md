# AstroBlog

**Plataforma de Blogs Personales con Multi-Inquilino (Estilo Blogspot)**

Creamos una plataforma para que cualquiera pueda registrarse y tener su propio blog al instante. Nos basamos en la arquitectura multi-inquilino (multi-tenant) usando una sola base de código pero con bases de datos independientes para cada blog. Así, cada espacio funciona como un sitio web propio con su subdominio y diseño personalizado.

## Cómo lo resolvimos

Para armar el sistema tipo Blogger y que no se mezclen las cosas de los usuarios, programamos esto:
1. Una base de datos para cada uno: Cada blog que se registra crea su propia base de datos física (`astroblog_tenant_<id>`). Las publicaciones y categorías de un blog se quedan ahí, totalmente aisladas de los demás.
2. Subdominios dinámicos: El sistema detecta qué blog cargar leyendo el subdominio desde donde entras (`{subdomain}.localhost`).
3. Diseño personalizado al instante: Los colores, la bio, la foto y las fuentes que elige el blogger se aplican usando variables CSS en tiempo real cuando alguien entra a leer.

## Qué funciones tiene

### Panel del Súper Administrador (Ruta `/admin`)
* Dashboard central para ver el estado de la plataforma.
* Métricas en tiempo real: blogs creados, usuarios activos y el total de posts en toda la plataforma (recorriendo dinámicamente las bases de datos de cada inquilino).
* Moderación para suspender blogs o borrarlos definitivamente (lo cual también borra su base de datos física).

### Panel del Blogger (Dashboard)
* CRUD de posts: Crear, editar, categorizar y borrar publicaciones.
* Portadas con AWS S3: Si configuras las llaves de AWS en el archivo `.env`, las fotos se suben directamente a S3. Si no, se guardan en la carpeta pública local de forma automática.
* Personalización de diseño:
  * Cambiar el nombre del blog y la biografía del autor.
  * Subir logo y foto de perfil.
  * Cambiar los colores de fondo, de texto, el color principal y el de los enlaces.
  * Cambiar la fuente (Inter, Roboto u Outfit).

### Vista Pública del Lector
* Carga el blog correcto usando el subdominio de la URL (por ejemplo, `juan.localhost:8000`).
* Aplica las fuentes y la paleta de colores del autor automáticamente.
* Protege la información para que un usuario solo pueda ver los datos de su propia base de datos.

## Cómo levantar el proyecto

Usamos Docker para que no tengas que configurar bases de datos ni dependencias locales.

1. Copia el archivo de configuración:
   ```bash
   cp .env.example .env
   ```

2. Configura AWS S3 (Opcional):
   Rellena estos campos en el `.env` si quieres probar la subida a S3. Si los dejas vacíos, las fotos se guardarán localmente de forma automática:
   ```env
   AWS_ACCESS_KEY_ID=tu_access_key
   AWS_SECRET_ACCESS_KEY=tu_secret_key
   AWS_DEFAULT_REGION=us-east-1
   ```

3. Levanta los contenedores:
   ```bash
   docker compose up -d --build
   ```

4. Instala las dependencias y compila el frontend:
   ```bash
   docker compose exec web composer install
   docker compose exec web npm install
   docker compose exec web npm run build
   ```

5. Genera la llave de la app y corre las migraciones iniciales:
   ```bash
   docker compose exec web php artisan key:generate
   docker compose exec web php artisan migrate --seed
   ```

## Cómo entrar a los blogs

Para probarlo localmente:
* La página principal está en `http://localhost:8000`.
* Los blogs que crees se abren con su subdominio, por ejemplo: `http://<subdominio>.localhost:8000`.
