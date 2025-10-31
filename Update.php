<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
  </head>
  <body>
    <style>
        .navbar{
            background-color: #2B3034;
            
        }

        .TextBar{
            display:flex;
            
            margin-left:220px;
            font-size: 14px;
           
        }
        .TextBar2{
            display:flex;
            gap:10px;


        }
        .Search{
            display:flex;
            
            padding-right:150px;
        }

        .Mahasiswa{
            
            margin-top: 20px;
            margin-left: 230px;
            padding-bottom:10px;
        }

      .Form{
            margin-left: 230px;
            padding-right:150px;
      }
      .Kelamin{
            display:flex;
            flex-direction: column;
      }

         .Form .input-form input {
        width: 75%;
        border-radius: 4px 4px 4px 4px;
        padding: 5px;
    }
    </style>


    <nav class="navbar " >
        <div class="container-fluid">
    <a class="navbar-brand" href="#">
      
      <span class="TextBar">
        <span class ="TextBar2">
            <img src="https://png.pngtree.com/element_our/png/20180905/real-estate-simple-logo-design-png_87528.jpg"
                alt="ini logo upn" style = "width:70px; height:50px;">
            <span style="color:white;"> Speda</span>
            <span  style="color: rgba(255, 255, 255, 0.253);">Home</span>
            <span style="color: white;">Update Mahasiswa</span>
        </span>
        
      </span>    
        
    </a>
    </div>
        </nav>
        
       <form action="Updateisi.php" method="POST">
        <div class="Form">
            <h2>Update Mahasiswa</h2>
            <div class="input-form">
                <label for="nim">NIM</label><br>
            <input type="hidden" name="id" id="id" value="<?= $_GET['id'] ?>">

                <input type="number" name="nim" id="nim" min="" max="" step="1" required><br>
                <label for="name">Name</label><br>
                <input type="text" name="name" id="name" placeholder=""><br>
            </div>
            <label for="jk">Jenis Kelamin</label><br>
            <input type="radio" name="jk" id="jk" value="Laki-Laki">Laki-Laki <br>
            <input type="radio" name="jk" id="jk" value="Perempuan">Perempuan <br>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
     


</html>