<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/register.css">
    <style>
        html, body{
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color:#008cba; 
    height:100%;
}
.container{ 
   height:100%;
   display:flex;
   align-items:center;
   justify-content:center;
}
.content{
    background-color:white;
    width:500px;
    height: 550px;
    max-height: 1000px;
}
img{
    width: 100%;
    height: 25%;
}
.form-title{
    padding:10px 40px 0px;
}
form{
    padding:0px 40px;
}
input[type=text], [type=email]{
    border: none;
    border-bottom: 1px solid black;
    outline:none;
    width:100%;
    margin: 8px 0;
    padding:10px 0;
}
input[type=number]{
    border: none;
    border-bottom: 1px solid black;
    outline:none;
    margin: 8px 0;
    padding:5px 0;
}
input :hover {
    background-color: red;
}
select{
    border: none;
    border-bottom: 1px solid black;
    outline:none;
    margin: 8px 0;
    padding:5px 0;
    width:50%;
}
.beside{
    display:flex;  
    justify-content: space-between;
}
button{
    color:#ffffff;
    background-color: #4caf50;
    height:40px;
    width:25%;
    margin-top:15px;
    cursor: pointer;
    border:none;
    border-radius:2%;
    outline:none;
    text-align:center;
    font-size:16px;
    text-decoration:none;
    -webkit-transition-duration:0.4s;
    transition-duration:0.4s;
}
button:hover{
    background-color:#333333;
}
    </style>
</head>
<body>
    <div class="container">
    <div class="content">
       <img src="https://res.cloudinary.com/debbsefe/image/upload/f_auto,c_fill,dpr_auto,e_grayscale/image_fz7n7w.webp" alt="header-image" class="cld-responsive">
            <h1 class="form-title">Update here Here</h1>
            <form method="post" action="/updatestd/{{$std->id}}">
                @csrf
               <input type="text" placeholder="NAME" name="name" value="{{$std->name}}">
               @error('name')
                   <span style="color: red;">{{$message}}</span>
               @enderror
            <div class="beside">
                <input type="number" placeholder="PHONE NUMBER" name="number" value="{{$std->number}}">
                 @error('number')
                   <span style="color: red;">{{$message}}</span>
               @enderror
                <select name="gander">
                    <option selected disabled>GENDER</option>
                    <option value="male" {{$std->gander =="male" ? 'selected': ''}}>MALE</option>
                    <option value="female" {{$std->gander =="female" ? 'selected': ''}}>FEMALE</option>
                
                </select>
                   @error('gander')
                   <span style="color: red;">{{$message}}</span>
               @enderror
            </div>
                <input type="email" placeholder="EMAIL ADDRESS" name="email" value="{{$std->mail}}">
                 @error('email')
                   <span style="color: red;">{{$message}}</span>
               @enderror
                <input type="text" placeholder="Password" name="password" value="{{$std->password}}">
                 @error('password')
                   <span style="color: red;">{{$message}}</span>
               @enderror<br>
                <button type="submit">Submit</button>
            </form>
        </div>
 </div>

</body>
</html>