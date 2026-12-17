// The native select keeps form submission and validation working without JavaScript.
function enhanceSelect(select) {
    const picker = document.createElement('details')
    picker.className = 'relative mt-1.5'
    picker.innerHTML = `
        <summary class="flex min-h-11 cursor-pointer items-center justify-between gap-2 rounded-xl border border-gray-300 bg-white px-3 py-2 font-medium">
            <span></span><i class="bi bi-chevron-down text-xs"></i>
        </summary>
        <div class="panel absolute inset-x-0 top-full z-20 mt-1 p-2 shadow-lg">
            <input type="search" placeholder="Поиск" aria-label="Поиск по списку" class="mb-1 w-full rounded-lg bg-gray-100 p-2">
            <div class="max-h-48 overflow-y-auto"></div>
            <p hidden class="p-2 text-gray-500">Ничего не найдено</p>
            <button type="button" class="mt-1 w-full rounded-lg bg-gray-100 py-2 text-brand">Готово</button>
        </div>`
    const summary = picker.querySelector('summary')
    const search = picker.querySelector('input')
    const list = picker.querySelector('.overflow-y-auto')
    const empty = picker.querySelector('p')
    const update = () => {
        const names = Array.from(select.selectedOptions, option => option.text)
        summary.querySelector('span').textContent = names.join(', ') || 'Выберите'
        summary.classList.toggle('text-gray-500', !names.length)
    }

    for (const option of select.options) {
        const row = document.createElement('label')
        row.className = 'flex cursor-pointer items-center gap-2 rounded-lg p-2 hover:bg-gray-100'
        const input = document.createElement('input')
        input.type = 'checkbox'
        input.checked = option.selected
        input.disabled = option.disabled
        input.className = 'size-4 shrink-0'
        input.addEventListener('change', () => {
            option.selected = input.checked
            select.dispatchEvent(new Event('change', { bubbles: true }))
            update()
        })
        row.append(input, option.text)
        list.append(row)
    }
    search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase()
        for (const row of list.children) row.hidden = !row.textContent.toLowerCase().includes(query)
        empty.hidden = !!list.querySelector('label:not([hidden])')
    })
    search.addEventListener('keydown', event => {
        if (event.key === 'Enter') event.preventDefault()
    })
    const close = () => {
        picker.open = false
        summary.focus()
    }
    picker.querySelector('button').addEventListener('click', close)
    picker.addEventListener('keydown', event => {
        if (picker.open && event.key === 'Escape') {
            event.stopPropagation()
            close()
        }
    })
    picker.addEventListener('toggle', () => {
        if (!picker.open) {
            search.value = ''
            search.dispatchEvent(new Event('input'))
        }
    })
    document.addEventListener('click', event => {
        if (!picker.contains(event.target)) picker.open = false
    })
    select.addEventListener('invalid', () => { picker.open = true })
    select.addEventListener('focus', () => summary.focus())
    summary.setAttribute('aria-label', select.labels[0]?.textContent.trim() || select.name)
    select.classList.add('sr-only')
    select.tabIndex = -1
    select.after(picker)
    update()
}

document.querySelectorAll('select[multiple]').forEach(enhanceSelect)
