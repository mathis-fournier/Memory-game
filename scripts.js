function addClass()
{
    var cards = document.querySelectorAll('.card');
    cards.forEach(function(card) 
    {
        card.addEventListener('click', function() {
            if (!card.classList.contains('flipped')) 
                {
                    card.classList.add('flipped');
                } 
                else
                {
                    card.classList.remove('flipped');
                }
        })
    })
}

addClass();