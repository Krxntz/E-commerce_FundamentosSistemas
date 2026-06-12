🛒 E-commerce - Fundamentos de
Sistemas
Este proyecto consiste en una plataforma de comercio electrónico orientada al aprendizaje y
simulación de los fundamentos de sistemas distribuidos, gestión de inventarios en tiempo real y
transacciones en línea seguras. La arquitectura está diseñada para ser escalable, modular y
fácil de mantener.

🚀 Características Principales
● Autenticación Segura: Registro e inicio de sesión de usuarios con contraseñas
encriptadas.
● Gestión de Catálogo: Visualización dinámica de productos categorizados con buscador
integrado.
● Carrito de Compras Eficiente: Persistencia de productos seleccionados por el usuario
antes de la orden.
● Simulación de Pagos: Pasarela de pago simulada para la validación y confirmación de
compras.
● Diseño Responsivo: Interfaz adaptable a dispositivos móviles, tablets y computadoras
de escritorio.

️ Stack Tecnológico
Capa Tecnologías Recomendadas

Frontend HTML5, CSS3, JavaScript (o Frameworks

como React / Vue.js)

Backend Node.js / Express, Python (Flask/Django) o

Java

Base de Datos MySQL, PostgreSQL (Relacional) o

MongoDB (NoSQL)
Despliegue AWS (EC2), Git y GitHub

📦 Requisitos Previos
Antes de comenzar con la instalación local o en la instancia de AWS, asegúrate de tener
instalado:
● Git
● Node.js (versión LTS) o el entorno correspondiente a tu backend
● Gestor de bases de datos de tu elección

⚙️ Instalación y Uso Local
Sigue estos sencillos pasos para levantar el entorno de desarrollo en tu computadora:
1. Clonar el repositorio:
git clone
https://github.com/Krxntz/E-commerce_FundamentosSistemas.git
2. Navegar al directorio del proyecto:
cd E-commerce_FundamentosSistemas
3. Instalar las dependencias del proyecto:
npm install
4. Configurar las variables de entorno:
Crea un archivo .env en la raíz del proyecto basándote en el archivo de ejemplo (si
existe) y añade las credenciales de tu base de datos y puertos.
5. Iniciar la aplicación:
npm start

🌐 Despliegue en AWS (EC2)
Si estás ejecutando este código en un servidor en la nube, recuerda mantener buenas prácticas
de infraestructura:
● Configurar correctamente los Security Groups de tu instancia de AWS para permitir
tráfico en los puertos correspondientes (HTTP: 80, HTTPS: 443, Puerto de tu App: ej.
3000).
● Utilizar gestores de procesos como pm2 para mantener el backend corriendo en segundo
plano sin interrupciones.
● No subir las variables de entorno o archivos .env al repositorio público; configúralos
directamente en la instancia de AWS.

📝 Licencia
Este proyecto está bajo la Licencia MIT. Para más detalles, consulta el archivo LICENSE si está
disponible en el repositorio.
