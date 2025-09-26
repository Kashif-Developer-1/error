 @extends('frontend.layout.eane')
    @section('content2')
 
 <div id="carouselExampleControlsNoTouching" class="carousel slide" data-bs-touch="false">
      <div class="carousel-inner slider">
        <div class="carousel-item active">

          <div class="slider2 text-light">
            <h1 class=" fastfood" style="font-size: 60px;font-family: 'dancing';">Fast Food Restaurant</h1>
            <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam
              esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero
              ipsam.</p>
            <button type="button" class=" rounded-5 w-25  btn btn- bg-warning text-light">Order Now</button>
          </div>
        </div>
        <div class="carousel-item">
          <div class="slider2 text-light">
            <h1 class=" fastfood" style="font-size: 60px;font-family: 'dancing'" ;>Fast Food Restaurant</h1>
            <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam
              esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero
              ipsam.</p>
            <button type="button" class=" rounded-5 w-25  btn btn- bg-warning text-light">Order Now</button>
          </div>
        </div>
        <div class="carousel-item">
          <div class="slider2 text-light">
            <h1 class=" fastfood" style="font-size: 60px;font-family: 'dancing'" ;>Fast Food Restaurant</h1>
            <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam
              esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero
              ipsam.</p>
            <button type="button" class=" rounded-5 w-25  btn btn- bg-warning text-light">Order Now</button>
          </div>
        </div>
      </div>
      <div class="container text-md-start text-center" style="margin-top: 80px; color: #fff;">
        <h1 class=" fastfood">Fast Food Restaurant</h1>
        <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam
          esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero
          ipsam.</p>
        <button type="button" class=" rounded-5  btn btn- bg-warning text-light">Order Now</button>
      </div>

    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControlsNoTouching"
    data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControlsNoTouching"
    data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
  </div>
  <div class="container">
    <div class="row mt-5 mb-5">
      <div class=" col-12 col-sm-12 col-md-6 col-lg-6">

        <div class="card mb-3 d-flex flex-row ps-4 bg-dark" style="height: 200px;">
          <div class="fakeburger">
            <img src="/assets/images/card1-1.jpg"
              class="card-img-top w-25 mt-3 rounded-circle h-75 w-100 border border-5 border-warning " alt="...">
          </div>
          <div class="card-body">
            <h5 class="card-title text-light mt-3" style="font-family: 'dancing';">Tasty Thursdays</h5>
            <p class="card-text text-light fs-1" style="font-family:'dancing';">
              99% <span class="fs-5">Off</span>
            </p>
            <button type="button" class=" rounded-5   btn btn- bg-warning text-light">Order Now <i
                class="fa-solid fa-cart-shopping text-light"></i></button>
          </div>
        </div>
      </div>
      <div class=" col-12 col-sm-12 col-md-6 col-lg-6">
        <div class="card mb-3 d-flex flex-row ps-4 bg-dark" style="height: 200px;">
          <div class="fakeburger">
            <img src="/assets/images/card2-2.jpg"
              class="card-img-top w-25 mt-3 rounded-circle w-100 h-75 border border-5 border-warning " alt="...">
          </div>
          <div class="card-body">
            <h5 class="card-title text-light mt-3" style="font-family: 'dancing';">Pizza Days</h5>
            <p class="card-text text-light fs-1" style="font-family:'dancing';">
              100% <span class="fs-5">Off</span>
            </p>
            <button type="button" class=" rounded-5   btn btn- bg-warning text-light">Order Now <i
                class="fa-solid fa-cart-shopping text-light"></i></button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="menu">
    <h1 class="text-center" style="font-family:'dancing';">Our Menu</h1>
    <ul class="nav justify-content-center">
      <li class="nav-item">
        <button class="nav-link  text-dark p-2 hover rounded hover" aria-current="page" href="#">All</button>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="#">Burger </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="#">Pasta</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="#">Pizza</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="#">Fries</a>
      </li>

    </ul>


    <div class="container">
      <div class="row mt-4">

        <div class=" col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">

              <div class="menupizza d-flex justify-content-center py-5 " style="border-bottom-left-radius: 30px;">
                <img src="/assets/images/f1.png" class="card-img-top" alt="..." style="height: 155px; width: 175px; ">
              </div>
              <div class="card-body bg-dark rounded-bottom-5 ">
                <h5 class="card-title text-light"> Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5">
                <img src="/assets/images/f2.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px; ">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Burger</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5 ">
                <img src="/assets/images/f3.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px;">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">

        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">

              <div class="menupizza d-flex justify-content-center py-5 ">
                <img src="/assets/images/f4.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px;">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light"> Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5">
                <img src="/assets/images/f5.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px; ">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Burger</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5 ">
                <img src="/assets/images/f6.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px;">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">

        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">

              <div class="menupizza d-flex justify-content-center py-5 ">
                <img src="/assets/images/f7.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px;">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light"> Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5">
                <img src="/assets/images/f8.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px; ">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Burger</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-4">
          <div class="card-group">
            <div class="card rounded-5">
              <div class="menupizza d-flex justify-content-center py-5 ">
                <img src="/assets/images/f9.png" class="  card-img-top" alt="..." style="height: 155px; width: 175px;">
              </div>
              <div class="card-body bg-dark rounded-bottom-5">
                <h5 class="card-title text-light">Delicious Pizza</h5>
                <p class="card-text text-light">This is a wider card with supporting text below as a natural lead-in to
                  additional
                  content. This content is a little bit longer.</p>
                <div class="d-flex justify-content-between">
                  <p class=" text-light card-text"><small class=" text-body-light">00$</small></p>
                  <i class="fa-solid fa-cart-shopping text-light bg-warning py-2 rounded-5"
                    style="height: 30px; width: 30px;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="view my-4 text-center ">
        <button type="button" class=" rounded-5   btn btn- bg-warning text-light">Order Now</button>
      </div>
    </div>

  </div>
  <div class="container-fluid bg-dark" style="padding: 80px 0px; margin: 70px 0px;">
    <div class="container d-md-flex justify-content-md-between align-items-center ">
      <div class="boximg" style="width: 40%; margin: auto;">
        <img src="/assets/images/about-img.png" alt="" style="width: 100%;">
      </div>

      <div class=" text-md-start text-center" style="width: 80%; margin: auto;">
        <h1 class="text-light" style="font-family:'dancing';">
          We Are Feane
        </h1>
        <p class="text-light">There are many variations of passages of Lorem Ipsum available, but the majority have
          suffered alteration in some form, by injected humour, or randomised words which don't look even slightly
          believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything
          embarrassing hidden in the middle of text. All</p>
        <div class="view my-4  ">
          <button type="button" class=" rounded-5   btn btn- bg-warning text-light">Order Now</button>
        </div>
      </div>
    </div>
  </div>
  <div class="container" style="margin-top: 100px;margin-bottom: 100px;">
    <h1 style="font-family:'dancing';">Book A Table</h1>
    <div class="d-md-flex justify-content-md-between">
      <div style="width: 100%;">
        <form>
          <input type="text" placeholder="Your Name" style="margin-top: 10px;">
          <input type="text" placeholder="Phone Number" style="margin-top: 10px;">
          <input type="email" placeholder="Your Email" style="margin-top: 10px;">
          <input type="number" min="1" max="12" placeholder="How Many Persons?" style="margin-top: 10px;">
          <input type="date" style="margin-top: 10px;">
        </form>
      </div>
      <div style="width: 100%;padding: 10px;">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d9856.790245497139!2d70.27621842112018!3d28.41724433072963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1753165082650!5m2!1sen!2s"
          width="100%" height="280" style="border:0;border-radius: 10px;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
    <button class="btn btn-warning text-light rounded-5 mt-4" style="width: 200px; height: 50px;" type="submit">Book
      Now</button>
  </div>
  <div class="bg bg-dark text-center" style="color: white;padding: 40px 0;">
    <div class="container">
      <div class="row" style="margin-bottom: 100px;">
        <div class="col-md-4 col-12" style="margin-top: 40px;">
          <h1 style="font-size: 35px; font-family:'dancing';text-align: center;">Contact Us</h1>
          <p style="line-height: 30px;"><i class="fa-solid fa-location-dot"></i> Location <br><i
              class="fa-solid fa-phone"></i> Call +01 1234567890 <br> <i class="fa-solid fa-envelope"></i>
            demo@gmail.com</p>
        </div>
        <div class="col-md-4 col-12" style="margin-top: 40px;">
          <h1 style=" font-size: 35px; font-family:dancing;text-align: center;">Feane</h1>
          <p>Necessary, making this the first true generator on the Internet. It uses a dictionary of
            over 200 Latin words, combined with</p>
          <div class="d-flex justify-content-center">
            <div><i class="fa-brands fa-facebook-f"></i></div>
            <div><i class="fa-brands fa-twitter"></i></div>
            <div><i class="fa-brands fa-linkedin"></i></div>
            <div><i class="fa-brands fa-instagram"></i></div>
            <div><i class="fa-brands fa-pinterest"></i></div>
          </div>
        </div>
        <div class="col-md-4 col-12" style="margin-top: 40px;">
          <h1 style=" font-size: 35px; font-family: dancing;text-align: center;">Opening Hours</h1>
          <p style="line-height: 40px;">Everyday <br>10.00 Am -10.00 Pm</p>
        </div>
      </div>
      <div>
        <p>© 2025 All Rights Reserved By Free Html Templates</p>
        <p> © Distributed By ThemeWagon</p>
      </div>
    </div>
  </div>
  @endsection