@extends('layouts.app')
@section('title','inicio')
@section('content')

<div class="container my-5">
  <div class="row text-center">
    <h1 class="titulo col-12">Constructora del Sur</h1>
<style>
  .hero {
    background-image: url('https://img.freepik.com/free-photo/carpenter-implements-wooden-desk_23-2148180598.jpg'); 
    background-size: cover;       
    background-position: center;  
    height: 100vh;               
    display: flex;
    justify-content: center;      
    align-items: center;         
    text-align: center;
    color: #fff;                  
    position: relative;
  }

  .hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5); 
  }

  .hero-content {
    position: relative; 
    z-index: 1;
    max-width: 800px;
  }

  .hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
  }

  .hero p {
    font-size: 1.2rem;
    line-height: 1.6;
  }


</style>

<div class="hero">
  <div class="hero-content">
    <p>
      Construimos tus sueños con calidad, seguridad y confianza. 
      Somos tu aliado en cada proyecto, desde los cimientos hasta los acabados. 
      ¡Haz realidad tu obra con nosotros!
    </p>
   
  </div>
</div>

<div class="container my-5">
  <div class="row text-center">

    
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://th.bing.com/th/id/R.98c93e39a81cc2da930701135cda3955?rik=qnmvVyEpy3FcBg&riu=http%3a%2f%2fwww.betoniarnia-dopiewo.pl%2fimages%2fcegla.JPG&ehk=2bofDsB7recmcRjSryQFSfGLOBGFWvwO71Z%2fZ2tudUI%3d&risl=&pid=ImgRaw&r=0" 
        class="card-img-top" alt="Imagen 1">
        <div class="card-body">
          <h5 class="card-title">Ladrillo</h5>
          <p class="card-text">El mejor ladrillo para tu obra: resistencia garantizada de 20 MPa y medidas prácticas de 14 x 10 x 6.5 cm. ¡Fuerza y calidad en cada pieza!</p>
          <a href="#" class="btn btn-primary">Pedir</a>
        </div>
      </div>
    </div>

    
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://tse1.mm.bing.net/th/id/OIP.KfRlP1jvoE_eg0uHKzGN2wHaGS?r=0&w=2560&h=2173&rs=1&pid=ImgDetMain&o=7&rm=3"
         class="card-img-top" alt="Imagen 2">
        <div class="card-body">
          <h5 class="card-title">Piedra</h5>
          <p class="card-text">Piedra caliza de alta resistencia 50 MPa. La fuerza y calidad que tu obra necesita</p>
          <a href="#" class="btn btn-success">Pedir</a>
        </div>
      </div>
    </div>

    
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://http2.mlstatic.com/D_NQ_NP_987089-MLM40468141236_012020-F.jpg" class="card-img-top" alt="Imagen 3">
        <div class="card-body">
          <h5 class="card-title">Arena</h5>
          <p class="card-text">Arena limpia y de excelente calidad, ideal para mezclas fuertes y acabados perfectos. ¡La base de una buena construcción!</p>
          <a href="#" class="btn btn-danger">Pedir</a>
        </div>
      </div>
    </div>

   
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://oak-timber.dk/wp-content/uploads/2023/02/image1-scaled.jpeg"
         class="card-img-top" alt="Imagen 2">
        <div class="card-body">
          <h5 class="card-title">Madera</h5>
          <p class="card-text">Madera de pino: resistente, versátil y con el mejor acabado natural. ¡Ideal para tu obra o proyecto de carpintería!</p>
          <a href="#" class="btn btn-success">Pedir</a>
        </div>
      </div>
    </div>

       
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://th.bing.com/th/id/R.0e9bd07bfe6de8b8433f68d1e298d41c?rik=zsMlWszM9XKeLA&riu=http%3a%2f%2fjpnovacero.com%2fimages%2fproductos%2fhierros.jpg&ehk=Tb9nRYxQBZoS9EMgbGqlcnHnx1GdMEHu9BzU4wMWqVE%3d&risl=&pid=ImgRaw&r=0"
         class="card-img-top" alt="Imagen 2">
        <div class="card-body">
          <h5 class="card-title">Hierro</h5>
          <p class="card-text">Acero estructural: máxima resistencia y seguridad para tus construcciones.</p>
          <a href="#" class="btn btn-success">Pedir</a>
        </div>
      </div>
    </div>

       
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="https://www.cementosinka.com.pe/wp-content/uploads/2018/09/05-CEMENTO-INKA-Donde-comprar-cemento-.jpg"
         class="card-img-top" alt="Imagen 2">
        <div class="card-body">
          <h5 class="card-title">Cemento</h5>
          <p class="card-text">Cemento de alta calidad, la base de construcciones fuertes y duraderas</p>
          <a href="#" class="btn btn-success">Pedir</a>
        </div>
      </div>
    </div>

  </div>
</div>


<style>
  body {
    background-color: #090502ff; 
    color: #fff; 
  }

  h1.titulo {
    background-color: #e96f23ff; 
    color: #000000ff; 
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 40px;
  }

  .card {
    background-color: #ffffff; 
    color: #333; 
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }

  .card-title {
    color: #ea690eff; 
    font-weight: bold;
  }

  .btn {
    background-color: #000 !important; 
    color: #fff !important; 
    border: none;
    border-radius: 25px;
    font-weight: bold;
    transition: 0.3s;
  }

  .btn:hover {
    background-color: #333 !important; 
  }
</style>


    
    
    
  </div>
</div>
@endsection
