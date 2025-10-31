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
            <img src="data:image/jpeg;base64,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" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
            <span style="color:white;"> Speda</span>
            <span  style="color: rgba(255, 255, 255, 0.253);">Home</span>
            <span style="color: white;">Tambah Mahasiswa</span>
        </span>
        
      </span>    
        
    </a>
    </div>
        </nav>
        
       <form action="Tambah.php" method="POST">
        <div class="Form">
            <h2>Tambah Mahasiswa</h2>
            <div class="input-form">
                <label for="nim">NIM</label><br>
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