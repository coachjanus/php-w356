<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Users management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/admin/users/create"><button type="button" class="btn btn-sm btn-outline-secondary">Create New</button></a>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle"><span data-feather="calendar" class="align-text-bottom"></span>
            This week
        </button>
    </div>
</div>
<div class="container">
  <div>

    <div class="row g-5">
      <div class="col-md-5 col-lg-4 order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-primary">users</span>
          <span class="badge bg-primary rounded-pill">20</span>
        </h4>
        <ul class="list-group mb-3">
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Active users</h6>
              <small class="text-muted">Brief description</small>
            </div>
            <span class="text-muted">12</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Not active users</h6>
              <small class="text-muted">Brief description</small>
            </div>
            <span class="text-muted">8</span>
          </li>
        </ul>

        
      </div>
      <div class="col-md-7 col-lg-8">
        <h4 class="mb-3">Edit user</h4>
        <form class="needs-validation" novalidate method="POST" action="/admin/users/update" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?=$user->id?>">
          
          <div class="row g-3">
          
            <div class="col-sm-6">
              <label for="username" class="form-label">User name</label>
              <div class="input-group has-validation">
                <input type="text" class="form-control" id="username" name="name" value="<?=$user->name?>" required>
              <div class="invalid-feedback">
                  user name is required.
                </div>
              </div>
            </div>
            
            <div class="col-sm-6">
              <label for="email" class="form-label">User Email:</label>
              <div class="input-group has-validation">
                <input type="email" class="form-control" id="email" name="email"  value="<?=$user->email?>" required>
                <div class="invalid-feedback">
                  Valid email is required.
                </div>
              </div>
            </div>
            
            
            <div class="col-md-6">
              <label for="role" class="form-label">Role</label>
              <select class="form-select" id="role" required name="role_id">
                <option value="">Choose...</option>
                <?php foreach($roles as $role):?>
                <option value="<?=$role->id?>" <?php echo ($role->id == $user->role_id ? "selected" : "")?>><?=$role->name?></option>
                <?php endforeach?>
              </select>
              <div class="invalid-feedback">
                Please select a valid role.
              </div>
          </div>

          </div>


          <h4 class="mb-3">Status</h4>
          <div class="form-check">
            <input type="checkbox" name="status" class="form-check-input" id="status" <?php echo ($user->status == 1)? 'checked': '';?>>
            <label class="form-check-label" for="status">(Check if active)</label>
          </div>

          

          <hr class="my-4">
          <button class="w-100 btn btn-primary btn-lg" type="submit">Update</button>
        </form>
      </div>
    </div>
  </div>

  
</div>