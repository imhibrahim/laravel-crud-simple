<h1>all Data</h1>

<form action="/search" method="get">
    <input type="text" placeholder="searching ....." name="search">
    <button>Search</button>
</form>
<table border="1">
    <thead>
        <tr>
            <th>id</th>
            <th>Name</th>
            <th>Mail</th>
            <th>password</th>
            <th>Gander</th>
            <th>Action</th>
            
        </tr>
    </thead>
    <tbody>

      
    @if ($data->isEmpty())
              <tr style="text-align: center;">
               <td colspan="6">No Data Found</td>
              </tr>
         @else
          @foreach ($data as $user )
          <tr>
                <td>{{$user->id}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->mail}}</td>
                <td>{{$user->password}}</td>
                <td>{{$user->gander}}</td>
                <td>
                    <a href="{{'sdelete/'.$user->id}}">Delete</a>
                    <a href="{{'Sedit/'.$user->id}}">Edit</a>
                </td>
            </tr>
                @endforeach
         @endif
    
    </tbody>
</table>