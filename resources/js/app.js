import {
    ArrowRight,
    ArrowUpRight,
    Building2,
    Calculator,
    ChartNoAxesCombined,
    ChartSpline,
    ChefHat,
    Check,
    ChevronDown,
    ChevronsUpDown,
    Coffee,
    Crown,
    Database,
    Hammer,
    Info,
    LayoutDashboard,
    LogOut,
    Menu,
    NotebookTabs,
    NotebookText,
    Package,
    PackageOpen,
    PanelLeftClose,
    Pencil,
    Percent,
    Play,
    Plus,
    ReceiptText,
    Save,
    Sparkles,
    Store,
    Shirt,
    Target,
    Trash2,
    createIcons,
} from 'lucide';

const icons = {
    ArrowRight,
    ArrowUpRight,
    Building2,
    Calculator,
    ChartNoAxesCombined,
    ChartSpline,
    ChefHat,
    Check,
    ChevronDown,
    ChevronsUpDown,
    Coffee,
    Crown,
    Database,
    Hammer,
    Info,
    LayoutDashboard,
    LogOut,
    Menu,
    NotebookTabs,
    NotebookText,
    Package,
    PackageOpen,
    PanelLeftClose,
    Pencil,
    Percent,
    Play,
    Plus,
    ReceiptText,
    Save,
    Sparkles,
    Store,
    Shirt,
    Target,
    Trash2,
};

const renderIcons = () => createIcons({
    icons,
    attrs: {
        'aria-hidden': 'true',
        'stroke-width': 1.5,
    },
});

renderIcons();

const appShell = document.querySelector('[data-app-shell]');
const sidebar = document.querySelector('#sidebar');
const collapseButton = document.querySelector('[data-sidebar-collapse]');

if (appShell && window.localStorage.getItem('sidebar-collapsed') === 'true') {
    appShell.classList.add('sidebar-collapsed');
}

collapseButton?.addEventListener('click', () => {
    appShell?.classList.toggle('sidebar-collapsed');
    window.localStorage.setItem(
        'sidebar-collapsed',
        String(appShell?.classList.contains('sidebar-collapsed'))
    );
});

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
});

const companyMenuButton = document.querySelector('[data-company-menu]');
const companyNav = document.querySelector('[data-company-nav]');

companyMenuButton?.addEventListener('click', () => {
    companyNav?.classList.toggle('open');
    companyMenuButton.setAttribute(
        'aria-expanded',
        String(companyNav?.classList.contains('open'))
    );
});

companyNav?.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
        companyNav.classList.remove('open');
        companyMenuButton?.setAttribute('aria-expanded', 'false');
    }
});

document.querySelectorAll('[data-company-profile] a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const target = document.querySelector(link.getAttribute('href'));

        if (!target) {
            return;
        }

        event.preventDefault();
        history.pushState(null, '', link.getAttribute('href'));
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

if (document.querySelector('[data-company-profile]') && window.location.hash) {
    window.requestAnimationFrame(() => {
        document.querySelector(window.location.hash)?.scrollIntoView({
            behavior: 'auto',
            block: 'start',
        });
    });
}

const companySections = document.querySelectorAll(
    '[data-company-profile] section[id]'
);

if (companySections.length > 0 && companyNav) {
    const sectionObserver = new IntersectionObserver((entries) => {
        const visibleSection = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

        if (!visibleSection) {
            return;
        }

        companyNav.querySelectorAll('a').forEach((link) => {
            link.classList.toggle(
                'active',
                link.getAttribute('href') === `#${visibleSection.target.id}`
            );
        });
    }, {
        rootMargin: '-25% 0px -65%',
        threshold: [0, .25, .5],
    });

    companySections.forEach((section) => sectionObserver.observe(section));
}

const profitSimulator = document.querySelector('[data-profit-simulator]');

if (profitSimulator) {
    const costInput = profitSimulator.querySelector('[data-simulator-cost]');
    const marginInput = profitSimulator.querySelector('[data-simulator-margin]');
    const priceOutput = profitSimulator.querySelector('[data-simulator-price]');
    const profitOutput = profitSimulator.querySelector('[data-simulator-profit]');
    const marginOutput = profitSimulator.querySelector('[data-simulator-margin-output]');
    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    const updateSimulation = () => {
        const cost = Math.max(0, Number(costInput.value) || 0);
        const margin = Math.min(95, Math.max(1, Number(marginInput.value) || 1));
        const price = cost / (1 - (margin / 100));
        const profit = price - cost;

        priceOutput.textContent = rupiah.format(Math.ceil(price));
        profitOutput.textContent = rupiah.format(Math.ceil(profit));
        marginOutput.textContent = `${margin}%`;
    };

    costInput.addEventListener('input', updateSimulation);
    marginInput.addEventListener('input', updateSimulation);
    updateSimulation();
}

document.addEventListener('click', (event) => {
    const form = event.target.closest('form[data-confirm]');

    if (form && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

const recipeBuilder = document.querySelector('[data-recipe-builder]');

if (recipeBuilder) {
    const recipeList = recipeBuilder.querySelector('[data-recipe-list]');
    const template = recipeBuilder.querySelector('[data-recipe-template]');
    const addButton = recipeBuilder.querySelector('[data-add-row]');
    const aiButton = recipeBuilder.querySelector('[data-ai-parse]');
    const aiStatus = recipeBuilder.querySelector('[data-ai-status]');

    const addRecipeRow = (ingredientId = '', quantity = '') => {
        const index = recipeList.children.length;
        const html = template.innerHTML.replaceAll('__INDEX__', index);
        recipeList.insertAdjacentHTML('beforeend', html);

        const row = recipeList.lastElementChild;
        row.querySelector('select').value = ingredientId;
        row.querySelector('input').value = quantity;
        renderIcons();
    };

    addButton.addEventListener('click', () => addRecipeRow());

    recipeList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-row]');

        if (removeButton && recipeList.children.length > 1) {
            removeButton.closest('.recipe-row').remove();
        }
    });

    if (recipeList.children.length === 0) {
        addRecipeRow();
    }

    aiButton.addEventListener('click', async () => {
        const recipeText = recipeBuilder.querySelector('[name="recipe_text"]').value.trim();

        if (!recipeText) {
            aiStatus.textContent = 'Tulis detail resep terlebih dahulu.';
            return;
        }

        aiButton.disabled = true;
        aiStatus.textContent = 'Menganalisis resep...';

        try {
            const response = await fetch(recipeBuilder.dataset.aiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ recipe_text: recipeText }),
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message ?? 'Resep gagal diproses.');
            }

            const availableOptions = [...template.content.querySelectorAll('option[data-name]')];
            const matchedIngredients = result.ingredients.map((item) => {
                const normalizedName = item.name.toLowerCase();
                const option = availableOptions.find((candidate) => {
                    const candidateName = candidate.dataset.name;
                    return candidate.dataset.unit === item.unit
                        && (candidateName.includes(normalizedName) || normalizedName.includes(candidateName));
                });

                return option ? { id: option.value, quantity: item.quantity } : null;
            }).filter(Boolean);

            if (matchedIngredients.length === 0) {
                aiStatus.textContent = 'Bahan hasil AI belum tersedia di master bahan.';
                return;
            }

            recipeList.innerHTML = '';
            matchedIngredients.forEach((item) => addRecipeRow(item.id, item.quantity));
            aiStatus.textContent = `${matchedIngredients.length} bahan berhasil dicocokkan. Periksa sebelum menyimpan.`;
        } catch (error) {
            aiStatus.textContent = error.message;
        } finally {
            aiButton.disabled = false;
        }
    });
}
