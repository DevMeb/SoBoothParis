//Selectors
const dropdownLocation = document.querySelector('#dropdownLocation')
const dropdownMenuLocation = document.querySelector('#dropdownMenuLocation')

const dropdownBorne = document.querySelector('#dropdownBorne')
const dropdownMenuBorne = document.querySelector('#dropdownMenuBorne')


let selectedIndex = -1
const menuLocationItems = dropdownMenuLocation.querySelectorAll('a')
const menuBorneItems = dropdownMenuBorne.querySelectorAll('a')


//Functions
const selectNextItem = (items) => {
    selectedIndex = (selectedIndex === items.length - 1) ? 0 : selectedIndex + 1
    items[selectedIndex].focus()
}

const selectPreviousItem = (items) => {
    selectedIndex = (selectedIndex === 0) ? items.length - 1 : selectedIndex - 1
    items[selectedIndex].focus();
}

//Events
dropdownLocation.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowDown') {
        selectNextItem(menuLocationItems)
    } else if (event.key === 'ArrowUp') {
        selectPreviousItem(menuLocationItems)
    }
})

dropdownBorne.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowDown') {
        selectNextItem(menuBorneItems)
    } else if (event.key === 'ArrowUp') {
        selectPreviousItem(menuBorneItems)
    }
})
