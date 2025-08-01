<form method="post" action="/auth/signup">
  <h1 class="h3 mb-3 fw-normal">Please sign up</h1>
  <div class="form-floating"> 
    <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" name="email"> 
    <label for="floatingInput">Email address</label> 
  </div>
  <div class="form-floating"> 
    <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name="password"> 
    <label for="floatingPassword">Password</label> 
  </div>
  <div class="form-floating"> 
    <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name="cnf-password"> 
    <label for="floatingPassword">Confirm Password</label> 
  </div>
  <div class="form-check text-start my-3"> 
    <input class="form-check-input" type="checkbox" value="remember-me"
                    id="checkDefault"> 
    <label class="form-check-label" for="checkDefault">
                    Remember me
    </label> 
  </div> 
  <button class="btn btn-primary w-30 py-2" type="submit">Sign up</button>

</form>
