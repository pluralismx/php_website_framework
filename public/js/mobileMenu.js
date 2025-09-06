document.addEventListener('DOMContentLoaded', function(){

    const menuItems = [
        { icon: "./images/home-white.png", path: '/', label: 'Home' },
        { icon: "./images/services-white.png", path: '/services', label: 'Services' },
        { icon: "./images/about-white.png", path: '/dental-house-tijuana', label: 'About us' },
        { icon: "./images/contact-white.png", path: '/contact', label: 'Contact' }
    ];


    var MenuIconContainer = document.querySelector('.MenuIconContainer');

    var MenuModal = document.querySelector('.MobileMenuModal');
    
    MenuIconContainer.addEventListener('click', function() {
        if(MenuModal.classList.contains("hidden")){
            MenuModal.classList.remove("hidden");
            MenuModal.classList.add("visible");
        }else {
            MenuModal.classList.remove("visible");
            MenuModal.classList.add("hidden");
        }
    });


    menuItems.forEach((item)=>{
        let list = document.querySelector('.mobileMenu');
        let option = document.createElement('li');
        let icon = document.createElement('img');
        let text = document.createElement('span');
        let anchor = document.createElement('a');

        icon.src = item.icon;
        anchor.href = item.path;
        text.innerHTML = item.label;
        option.classList.add('label');
        anchor.appendChild(icon);
        anchor.appendChild(text);
        option.appendChild(anchor);

        list.appendChild(option);
    });


});