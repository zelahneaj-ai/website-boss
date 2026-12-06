package com.elzay.myporfolio.ui

import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.padding
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.AdminPanelSettings
import androidx.compose.material.icons.filled.Code
import androidx.compose.material.icons.filled.DesignServices
import androidx.compose.material.icons.filled.Email
import androidx.compose.material.icons.filled.Home
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.vector.ImageVector
import com.elzay.myporfolio.ui.screens.AdminScreen
import com.elzay.myporfolio.ui.screens.ContactScreen
import com.elzay.myporfolio.ui.screens.HomeScreen
import com.elzay.myporfolio.ui.screens.ProjectsScreen
import com.elzay.myporfolio.ui.screens.ServicesScreen
import com.elzay.myporfolio.ui.theme.MyPorfolioTheme

sealed class Screen(val route: String, val title: String, val icon: ImageVector) {
    object Home : Screen("home", "Home", Icons.Default.Home)
    object Projects : Screen("projects", "Projects", Icons.Default.Code)
    object Services : Screen("services", "Services", Icons.Default.DesignServices)
    object Contact : Screen("contact", "Contact", Icons.Default.Email)
    object Admin : Screen("admin", "Admin", Icons.Default.AdminPanelSettings)
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun WebsiteBossApp() {
    MyPorfolioTheme {
        val items = listOf(
            Screen.Home,
            Screen.Projects,
            Screen.Services,
            Screen.Contact,
            Screen.Admin
        )
        var selectedScreen by remember { mutableStateOf<Screen>(Screen.Home) }

        Scaffold(
            topBar = {
                TopAppBar(
                    title = { Text("Janry Portfolio") },
                    colors = TopAppBarDefaults.topAppBarColors(
                        containerColor = MaterialTheme.colorScheme.primaryContainer,
                        titleContentColor = MaterialTheme.colorScheme.onPrimaryContainer
                    )
                )
            },
            bottomBar = {
                NavigationBar {
                    items.forEach { screen ->
                        NavigationBarItem(
                            icon = { Icon(screen.icon, contentDescription = screen.title) },
                            label = { Text(screen.title) },
                            selected = selectedScreen == screen,
                            onClick = { selectedScreen = screen }
                        )
                    }
                }
            }
        ) { innerPadding ->
            Surface(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(innerPadding),
                color = MaterialTheme.colorScheme.background
            ) {
                when (selectedScreen) {
                    Screen.Home -> HomeScreen(
                        onNavigateToProjects = { selectedScreen = Screen.Projects },
                        onNavigateToContact = { selectedScreen = Screen.Contact }
                    )
                    Screen.Projects -> ProjectsScreen()
                    Screen.Services -> ServicesScreen(
                        onNavigateToContact = { selectedScreen = Screen.Contact }
                    )
                    Screen.Contact -> ContactScreen()
                    Screen.Admin -> AdminScreen()
                }
            }
        }
    }
}
