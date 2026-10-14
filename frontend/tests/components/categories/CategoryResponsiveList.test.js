import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { computed } from 'vue';
import { useRoute, RouterLink } from 'vue-router';
import CategoryMobileList from '@components/categories/CategoryResponsiveList.vue';

vi.mock('vue-router', () => ({
    useRoute: vi.fn(),
    RouterLink: {
        template: '<a><slot /></a>',
        props: ['to']
    }
}));

describe('CategoryMobileList.vue', () => {
    const mockCategories = [
        { id: 1, name: 'Elektronika', description: 'Kütyük és gépek' },
        { id: 2, name: 'Ruházat', description: '' }
    ];

    const factory = (props = {}, routeName = 'categories.index') => {
        vi.mocked(useRoute).mockReturnValue({ name: routeName });

        return mount(CategoryMobileList, {
            props: {
                categories: mockCategories,
                canManage: false,
                canAdmin: false,
                deleteCategory: vi.fn(),
                ...props
            },
            global: {
                stubs: {
                    RouterLink: true
                }
            }
        });
    };

    it('helyesen rendereli ki a kategóriák listáját és azok adatait', () => {
        const wrapper = factory();
        const items = wrapper.findAll('.bg-white');

        expect(items).toHaveLength(2);
        expect(items[0].text()).toContain('Elektronika');
        expect(items[0].text()).toContain('Kütyük és gépek');
        expect(items[1].text()).toContain('Ruházat');
    });

    it('elrejti az akciógombokat (konténert), ha a felhasználónak nincs joga hozzájuk', () => {
        const wrapper = factory({ canManage: false, canAdmin: false });
        expect(wrapper.find('.border-t').exists()).toBe(false);
    });

    it('megjeleníti a Vissza gombot, ha NEM a categories.index oldalon vagyunk', () => {
        const wrapper = factory({ canManage: true }, 'products.show');
        const backButton = wrapper.find('router-link-stub[title="Back"]');
        expect(backButton.exists()).toBe(true);
    });

    it('elrejti a Vissza gombot, ha a categories.index oldalon vagyunk', () => {
        const wrapper = factory({ canManage: true }, 'categories.index');
        const backButton = wrapper.find('router-link-stub[title="Back"]');
        expect(backButton.exists()).toBe(false);
    });

    it('megjeleníti a Szerkesztés gombot, ha canManage igaz, de a Törlést elrejti', () => {
        const wrapper = factory({ canManage: true, canAdmin: false });
        
        expect(wrapper.find('router-link-stub[title="Edit"]').exists()).toBe(true);
        expect(wrapper.find('button[title="Delete"]').exists()).toBe(false);
    });

    it('megjeleníti a Törlés gombot, ha canAdmin igaz, de a Szerkesztést elrejti', () => {
        const wrapper = factory({ canManage: false, canAdmin: true });
        
        expect(wrapper.find('button[title="Delete"]').exists()).toBe(true);
        expect(wrapper.find('router-link-stub[title="Edit"]').exists()).toBe(false);
    });

    it('meghívja a deleteCategory függvényt a megfelelő kategóriával a törlés gombra kattintva', async () => {
        const deleteMock = vi.fn();
        const wrapper = factory({ canAdmin: true, deleteCategory: deleteMock });

        const deleteButton = wrapper.find('button[title="Delete"]');
        await deleteButton.trigger('click');

        expect(deleteMock).toHaveBeenCalledTimes(1);
        expect(deleteMock).toHaveBeenCalledWith(mockCategories[0]);
    });
});
