<template>
    <div>
        <b-navbar type="dark" variant="primary" toggleable>
            <b-navbar-toggle target="nav_dropdown_collapse"></b-navbar-toggle>
            <b-navbar-brand  :to="{ name: 'home' }">DLC-Admin</b-navbar-brand>
            <b-collapse is-nav id="nav_dropdown_collapse">
                <b-navbar-nav>
                    <b-nav-item :to="{ name: 'cop' }">Car calls</b-nav-item>
                    <b-nav-item :to="{ name: 'lop' }">Landing calls</b-nav-item>
                    <!-- Navbar dropdown -->
                    <b-nav-item-dropdown text="Parameters" right>
                        <b-dropdown-item :to="{ name: 'main.parameters' }">
                            Main Parameters
                        </b-dropdown-item>
                        <b-dropdown-item :to="{ name: 'auxilary.parameters' }">
                            Auxilary Parameters
                        </b-dropdown-item>
                        <b-dropdown-item :to="{ name: 'time.parameters' }">
                            Time Parameters
                        </b-dropdown-item>
                        <b-dropdown-item :to="{ name: 'input.parameters' }">
                            Input Parameters
                        </b-dropdown-item>
                        <b-dropdown-item :to="{ name: 'output.parameters' }">
                            Output Parameters
                        </b-dropdown-item>
                    </b-nav-item-dropdown>
                </b-navbar-nav>
                <b-navbar-nav class="ml-auto">
                    <b-nav-item-dropdown right>
                        <!-- Using button-content slot -->
                        <template slot="button-content">
                        <em>User</em>
                        </template>
                        <b-dropdown-item href="/logout">Signout</b-dropdown-item>
                    </b-nav-item-dropdown>
                </b-navbar-nav>
            </b-collapse>
        </b-navbar>
        <div class="container">
            <b-card>
                <router-view></router-view>
            </b-card>
        </div>
    </div>
</template>
<script>
    export default {}
</script>