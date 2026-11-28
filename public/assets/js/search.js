document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('customer-search');
    const results = document.getElementById('customer-results');
    const message = document.getElementById('search-message');
    if (!input || !results || !message) return;

    const initialRows = results.innerHTML;
    let timer;
    let controller;

    function addCell(row, value) {
        const cell = document.createElement('td');
        cell.textContent = value == null ? '' : String(value);
        row.appendChild(cell);
        return cell;
    }

    input.addEventListener('input', function () {
        window.clearTimeout(timer);
        const query = input.value.trim();
        if (query.length < 2) {
            if (controller) controller.abort();
            results.innerHTML = initialRows;
            message.textContent = query ? 'Type at least 2 characters to search.' : '';
            return;
        }

        timer = window.setTimeout(async function () {
            if (controller) controller.abort();
            controller = new AbortController();
            message.textContent = 'Searching...';
            try {
                const url = new URL(input.dataset.searchUrl, window.location.href);
                url.searchParams.set('q', query);
                const response = await fetch(url.toString(), {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal
                });
                const payload = await response.json();
                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Search is temporarily unavailable.');
                }

                results.replaceChildren();
                payload.customers.forEach(function (customer) {
                    const row = document.createElement('tr');
                    addCell(row, customer.full_name);
                    addCell(row, customer.phone);
                    const actionCell = document.createElement('td');
                    const link = document.createElement('a');
                    link.href = input.dataset.searchUrl.replace(/api\/customers\/search\.php$/, 'customers.php') +
                        '?id=' + encodeURIComponent(customer.customer_id);
                    link.textContent = 'View / edit';
                    actionCell.appendChild(link);
                    row.appendChild(actionCell);
                    results.appendChild(row);
                });
                message.textContent = payload.customers.length
                    ? payload.customers.length + ' matching customer(s).'
                    : 'No matching customers.';
            } catch (error) {
                if (error.name !== 'AbortError') {
                    message.textContent = error.message || 'Search is temporarily unavailable.';
                }
            }
        }, 250);
    });
});
