document.addEventListener('DOMContentLoaded', function() {
    
    const cards = [
        { 'comment': 'Love it it was so nice. I will recommend 100%', 'name': 'Luisa C.', 'initial': 'L'},
        { 'comment': 'Excellent service. Best in Tj', 'name': 'Peter S.', 'initial': 'R' },
        { 'comment': 'Great service. Close to the border', 'name': 'Jose P.', 'initial': 'J' },
        { 'comment': 'Best Value, they made me feel really happy', 'name': 'Andrea J.', 'initial': 'J', 'initial': 'A' },
        { 'comment': 'Me and my spouse went both to get our implants done', 'name': 'Ernestina P.', 'initial': 'E' }
    ];



    cards.forEach((item)=>{

        let cardContainer = document.querySelector('.DesktopCardContainer');
        let card = document.createElement('div');
        let commentBox = document.createElement('div');
        let text = document.createElement('p');
        let signatureContainer = document.createElement('div');
        let initialChip = document.createElement('div');
        let initialLetter = document.createElement('span');
        let firstName = document.createElement('p');
    
        card.classList.add('commentCardContainer');
        commentBox.classList.add('commentBox');
        text.classList.add('text');
        signatureContainer.classList.add('signatureContainer');
        initialChip.classList.add('InitialChip');

        text.innerHTML = item.comment;
        initialLetter.innerHTML = item.initial;
        firstName.innerHTML = item.name;
           
        card.appendChild(commentBox);
        commentBox.appendChild(text);
        card.appendChild(signatureContainer);
        signatureContainer.appendChild(initialChip);
        initialChip.appendChild(initialLetter);
        signatureContainer.appendChild(firstName);

        cardContainer.appendChild(card);

    });

    var actualCards = document.querySelectorAll(".commentCardContainer");
    var currentIndex = 0;
    var numCardsToShow = 3;
    
    function showSlides() {
        // Oculta todas las tarjetas
        actualCards.forEach(card => {
            card.style.display = "none";
        });
    
        // Muestra las siguientes 3 tarjetas
        for (let i = 0; i < numCardsToShow; i++) {
            let index = (currentIndex + i) % actualCards.length;
            actualCards[index].style.display = "flex";
        }
    }
    
    function nextSlide() {
        currentIndex = (currentIndex + numCardsToShow) % actualCards.length;
        showSlides();
    }

    function prevSlide() {
        currentIndex = (currentIndex - numCardsToShow) % actualCards.length;
        showSlides();
    }
    
    // Muestra las primeras 3 tarjetas al cargar la página
    showSlides();
        
    var nextButton = document.querySelector('#carouselNext');
    nextButton.addEventListener('click', function () {
        nextSlide();
    });

    var prevButton = document.querySelector('#carouselPrev');
    prevButton.addEventListener('click', function () {
        prevSlide();
    });

    // Mobile
    cards.forEach((item)=>{
        let cardCarousel = document.querySelector('.cardCarousel');
        let card = document.createElement('div');
        let commentBox = document.createElement('div');
        let text = document.createElement('p');
        let signatureContainer = document.createElement('div');
        let initialChip = document.createElement('div');
        let initialLetter = document.createElement('span');
        let firstName = document.createElement('p');

        card.classList.add('commentCardContainerMobile');
        commentBox.classList.add('commentBox');
        text.classList.add('text');
        signatureContainer.classList.add('signatureContainer');
        initialChip.classList.add('InitialChip');

        commentBox.innerHTML = item.comment;
        initialLetter.innerHTML = item.initial;
        firstName.innerHTML = item.name;
           
        card.appendChild(commentBox);
        commentBox.appendChild(text);
        card.appendChild(signatureContainer);
        signatureContainer.appendChild(initialChip);
        initialChip.appendChild(initialLetter);
        signatureContainer.appendChild(firstName);

        cardCarousel.appendChild(card);
    });

    var mobileCards = document.querySelectorAll(".commentCardContainerMobile");
    var mi = 0;
    
    mobileCards.forEach((card, index) => {
        card.style.display = (index === 0) ? "flex" : "none";
    });
    
    mi = 1; // Comenzar desde la segunda tarjeta
    
    // Configurar el intervalo para cambiar de tarjeta cada 3 segundos
    setInterval(function() {
        // Oculta todas las tarjetas
        mobileCards.forEach(card => {
            card.style.display = "none";
        });
    
        // Muestra la tarjeta actual
        mobileCards[mi].style.display = "flex";
        
        // Incrementa el índice y reinicia si es necesario
        mi++;
        if (mi >= mobileCards.length) {
            mi = 0;
        }
    }, 8000);

});




