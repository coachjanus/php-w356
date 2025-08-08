<div class="mt-3 d-flex justify-content-between">
  <h1><?=$title?></h1>
  <a href="/admin/users/create">
  <button class="btn btn-primary btn-lg" type="submit">Add new</button></a>
</div>
<div class="table-responsive">
  <?php if (count($users)>0):?>

  <table class="table table-striped table-sm">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">User name</th>
        <th scope="col">User email</th>
        <th scope="col">User status</th>
        <th scope="col">User role</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user):?>
      <tr>
        <td><?=$user->id?></td>
        <td><?=$user->name?></td>
        <td><?=$user->email?></td>
        <td><?=$user->status?></td>
        <td><?=$user->role?></td>
        <td>
          <a href="/admin/users/edit/<?=$user->id?>"><button class="btn btn-warning">Edit</button></a>
          <form action="/admin/users/destroy/<?=$user->id?>" method="POST" style="display: inline-block;">
              <input type="hidden" name="_method" value="DELETE">
              <input type="hidden" name="id" value="<?=$user->id?>">
              <input type="submit" class="btn btn-xs btn-danger" value="delete">
          </form>
        </td>
      </tr>
      <?php endforeach?>
    </tbody>
  </table>
<?php else:?>
  <h2>No users yet</h2>
<?php endif?>
</div>