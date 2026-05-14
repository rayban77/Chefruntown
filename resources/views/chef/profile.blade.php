<div id="tab-3" class="dash__tabs tabcontent fl">
    <div class="dash__content">
        <h1 class="dash__tabs--headings">Edit Profile</h1>
        <div class="dash__tabs--profileBox">
            <div class="dash__tabs--profile">
                <img src="{{ asset('chef/assets/img/user.png') }}" alt="profile-bg" />
                <i class="fad fa-edit" data-ripple></i>
            </div>
            <h2 class="dash__tabs--name"><i class="fad fa-hat-chef"></i> {{ Auth::user()->fname }} {{ Auth::user()->lname }}</h2>
            <h3 class="dash__tabs--position"><span>Position:</span> Chef</h3>
        </div>
        <form action="#" method="get">
            <div class="row">
                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Firstname</label>
                    <input type="text" value="Firstname" class="dash__tabs--inputs">
                </div>
                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Lastname</label>
                    <input type="text" value="Lastname" class="dash__tabs--inputs">
                </div>

                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Phone number</label>
                    <input type="number" value="000000000" class="dash__tabs--inputs">
                </div>
                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Email Address</label>
                    <input type="email" value="emaspaul@gmail.com" class="dash__tabs--inputs">
                </div>

                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Date of Birth</label>
                    <input type="date" max="2022-01-01" class="dash__tabs--inputs">
                </div>
                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Name of Resturant</label>
                    <input type="text" value="ChefRunTown Resturants L.T.D" class="dash__tabs--inputs">
                </div>

                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Address (Personal)</label>
                    <input type="text" value="1, Anderson Street, Califonia" class="dash__tabs--inputs">
                </div>
                <div class="col-lg-6">
                    <label class="dash__tabs--labels">Address of Resturant</label>
                    <input type="text" value="ChefRunTown Resturants" class="dash__tabs--inputs">
                </div>
                <input type="submit" value="Save" class="btn btn-primary dash__tabs--btn"
                    data-ripple></input>
            </div>
        </form>
    </div>
</div>
