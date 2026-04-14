@extends('layouts.app')

@section('content')

    <h1>Home</h1>
    <h2>Bookmarkly</h2>
    <p>El propósito de la aplicación es darle al usuario un espacio donde pueda registrar el título del contenido que desea consumir, estilo wishlist, ya sea libros o comics y llevar un control de progreso con etiquetas como “Finalizado”, “En progreso”, “Sin registro” y un área de texto que le permita al usuario anotar el capítulo/página en el que se dejó la lectura, al igual que una sección de comentarios para anotaciones personales del usuario. Con el fin de retomar la lectura fácilmente y evitar perder continuidad. 

El público objetivo de Bookmarkly son personas interesadas en la lectura, sin importar su edad o nivel académico, que buscan una herramienta práctica para registrar su progreso y continuar sus lecturas fácilmente. 

El funcionamiento es bastante simple, al iniciar sesión se tiene una vista principal donde se pueden registrar títulos en un listado, este listado parecido a tabla contiene textboxes donde el usuario especifica el título, capitulo donde última vez se registró, un indicador de estatus y un botón que al ser presionado despliega una ventana donde se puede agregar un comentario a través de un textbox. También se cuenta con un menú que permite navegar entre las vistas de registros.</p>

@endsection