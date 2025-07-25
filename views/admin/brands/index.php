<div class="mt-3 d-flex justify-content-between">
  <h1><?=$title?></h1>
  <a href="/admin/brands/create">
  <button class="btn btn-primary btn-lg" type="submit">Add new</button></a>
</div>
<div class="table-responsive small">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Name</th>
              <th scope="col">Actions</th> 
            </tr>
          </thead>
          <tbody>
            <?php foreach ($brands as $brand):?>
            <tr>
              <td><?=$brand->id?></td>
              <td><?=$brand->name?></td>
              <td>
                <a class="btn btn-info" href="/admin/brands/edit/<?=$brand->id?>">Edit</a>
                <form action="/admin/brands/destroy/<?=$brand->id?>" method="post" style="display: inline-block;">
                <input type="hidden" name="id" value="<?=$brand->id?>">
                <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </td>   
            </tr>
            <?php endforeach?>
            
          </tbody>
    </table>
</div>