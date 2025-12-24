@if(session('success'))
    <div style="color: green; background-color: #d4edda; padding: 10px; border-radius: 5px;">
        {{ session('success') }}
    </div>
@endif

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <div class="container">
    <div class="content">
       <img src="https://res.cloudinary.com/debbsefe/image/upload/f_auto,c_fill,dpr_auto,e_grayscale/image_fz7n7w.webp" alt="header-image" class="cld-responsive">
            <h1 class="form-title">Login Here</h1>
            <form>
          
                <input type="email" placeholder="EMAIL ADDRESS">
                <input type="password" placeholder="Password"><br>
                <button type="button">Submit</button>
            </form>
        </div>
 </div>

</body>
</html>