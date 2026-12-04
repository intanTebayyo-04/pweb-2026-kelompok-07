
import 'package:flutter/material.dart';

import '../core/theme/app_colors.dart';
import 'navigation/app_sidebar.dart';
import 'widgets/app_topbar.dart';

class MainLayout extends StatefulWidget {
  final String userName;
  final String userRole;
  final List<SidebarMenuItem> menuItems;
  final Widget child;

  const MainLayout({
    super.key,
    required this.userName,
    required this.userRole,
    required this.menuItems,
    required this.child,
  });

  @override
  State<MainLayout> createState() => _MainLayoutState();
}

class _MainLayoutState extends State<MainLayout> {
  String? activeMenu;

  @override
  void initState() {
    super.initState();
    if (widget.menuItems.isNotEmpty) {
      activeMenu = widget.menuItems.first.title;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      body: Row(
        children: [
          // Fixed sidebar
          AppSidebar(
            activeMenu: activeMenu ?? '',
            menuItems: widget.menuItems,
            onMenuSelected: (menu) {
              setState(() {
                activeMenu = menu;
              });
            },
          ),

          // Main content
          Expanded(
            child: Column(
              children: [
                AppTopbar(
                  pageTitle: activeMenu ?? 'Dashboard',
                  userName: widget.userName,
                  userRole: widget.userRole,
                ),

                Expanded(
                  child: SingleChildScrollView(
                    padding: const EdgeInsets.all(28),
                    child: widget.child,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
