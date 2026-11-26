const searchInput = document.querySelector('#record-search');
const searchResults = document.querySelector('#record-search-results');

if (searchInput && searchResults) {
    let searchTimer;

    searchInput.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        const query = searchInput.value.trim();

        if (query.length < 2) {
            searchResults.replaceChildren();
            return;
        }

        searchTimer = window.setTimeout(async () => {
            searchResults.textContent = 'Searching...';

            try {
                const url = `${searchInput.dataset.endpoint}?q=${encodeURIComponent(query)}`;
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Search failed.');
                }

                showResults(data);
            } catch (error) {
                searchResults.textContent = error.message;
            }
        }, 250);
    });

    function showResults(data) {
        searchResults.replaceChildren();
        const matches = [];

        data.customers.forEach((customer) => {
            matches.push({
                label: `Customer: ${customer.full_name} (${customer.meter_no})`,
                url: `customers.php?edit=${encodeURIComponent(customer.customer_id)}`,
            });
        });
        data.bills.forEach((bill) => {
            matches.push({
                label: `Bill: ${bill.full_name}, ${bill.billing_month}, ${bill.status}`,
                url: 'bills.php',
            });
        });

        if (matches.length === 0) {
            searchResults.textContent = 'No matching customers or bills.';
            return;
        }

        matches.forEach((match) => {
            const link = document.createElement('a');
            link.href = `${searchInput.dataset.baseUrl}/${match.url}`;
            link.textContent = match.label;
            searchResults.append(link);
        });
    }
}
