window.data = () => ({
    mobile: matchMedia('(width < 64rem)').matches,
    isSideMenuOpen: false,
    isProfileMenuOpen: false,
    isFilterOpen: false,
    toggleSideMenu() { this.isSideMenuOpen = !this.isSideMenuOpen },
    closeSideMenu() { this.isSideMenuOpen = false },
    toggleProfileMenu() { this.isProfileMenuOpen = !this.isProfileMenuOpen },
    closeProfileMenu() { this.isProfileMenuOpen = false },
    toggleFilter() { this.isFilterOpen = !this.isFilterOpen },
    closeFilter() { this.isFilterOpen = false },
})
