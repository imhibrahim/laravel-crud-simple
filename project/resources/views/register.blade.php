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
            <h1 class="form-title">Register Here</h1>
            <form method="post" action="/registeruser">
                @csrf
               <input type="text" placeholder="NAME" name="name">
               @error('name')
                   <span style="color: red;">{{$message}}</span>
               @enderror
            <div class="beside">
                <input type="number" placeholder="PHONE NUMBER" name="number">
                 @error('number')
                   <span style="color: red;">{{$message}}</span>
               @enderror
                <select name="gander">
                    <option selected disabled>GENDER</option>
                    <option value="male">MALE</option>
                    <option value="female">FEMALE</option>
                
                </select>
                   @error('gander')
                   <span style="color: red;">{{$message}}</span>
               @enderror
            </div>
                <input type="email" placeholder="EMAIL ADDRESS" name="email">
                 @error('email')
                   <span style="color: red;">{{$message}}</span>
               @enderror
                <input type="text" placeholder="Password" name="password">
                 @error('password')
                   <span style="color: red;">{{$message}}</span>
               @enderror<br>
                <button type="submit">Submit</button>
            </form>
        </div>
 </div>

</body>
</html>