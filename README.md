# Simulador de Negocios (Proyecto Integrador)

Plataforma web interactiva que simula la toma de decisiones empresariales.

## Instalación
##### 1. Clonar repositorio
  git clone URL
##### 2. Instalar dependencias
   composer install
##### 3. Configurar archivo .env
   cp .env.example .env
##### 4. Generar key
   php artisan key:generate
##### 5. Migrar base de datos
   php artisan migrate
##### 6. Levantar servidor
   php artisan serve

## Comando básicos de git.
#####  git init
Inicializa un nuevo repositorio git.
#####  git clone url-del-repo
Clona un repositorio desde una URL
#####  git status
Muestra el estado de los cambios 
##### git add (archivo) o git add .
Añade los cambios al área de preparación. 
git add (archivo) se usa si solo se quiere guardar un solo archivo al  staging area
git add . es para cuando se quieren guardar en el stagin area todos los archivos existentes con cambios. 
##### git commit -m "mensaje"
Confirma los cambios y se le agrega un mensaje (el mensaje debe ser descriptivo de que se hicieron en estos nuevos cambios)
##### git branch
Lista todas las ramas existentes 
##### git checkout (rama) 
Cambias de rama
##### git push
Envia los cambios a un repositorio remoto
##### git pull
Obtiene y fusiona los cambios desde u repo remoto
##### git stash
Guarda los cambios temporales y limpia el working tree
##### git stash pop
Restaura los cambios guardados en el stash .

