// Vyhľadávanie a zoradenie na stránke Moje hodnotenia
const list = document.getElementById('review-list');
const search = document.getElementById('review-search');
const sort = document.getElementById('review-sort');
const cards = [...list.children];

const compare = {
    newest: (a, b) => b.dataset.date.localeCompare(a.dataset.date),
    oldest: (a, b) => a.dataset.date.localeCompare(b.dataset.date),
    best: (a, b) => b.dataset.rating - a.dataset.rating,
    worst: (a, b) => a.dataset.rating - b.dataset.rating
};

function update() {
    const text = search.value.trim().toLocaleLowerCase('sk');
    let visible = 0;
    [...cards].sort(compare[sort.value]).forEach(card => {
        card.hidden = !card.dataset.title.toLocaleLowerCase('sk').includes(text);
        if (!card.hidden) visible++;
        list.appendChild(card);
    });
    document.getElementById('review-empty').hidden = visible > 0;
}

search.addEventListener('input', update);
sort.addEventListener('change', update);
