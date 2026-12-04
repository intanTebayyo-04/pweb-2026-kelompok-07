
import 'package:flutter/material.dart';

import '../../core/theme/app_colors.dart';

class AppSidebar extends StatelessWidget {
  final String activeMenu;
  final List<SidebarMenuItem> menuItems;
  final ValueChanged<String> onMenuSelected;

  const AppSidebar({
    super.key,
    required this.activeMenu,
    required this.menuItems,
    required this.onMenuSelected,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 250,
      color: AppColors.navy,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Logo
          Padding(
            padding: const EdgeInsets.all(24),
            child: Row(
              children: [
                const Icon(
                  Icons.fact_check_rounded,
                  color: Colors.white,
                  size: 32,
                ),
                const SizedBox(width: 12),
                const Text(
                  'PresensiQ',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 21,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ],
            ),
          ),

          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 20),
            child: Divider(color: Colors.white24),
          ),

          const SizedBox(height: 12),

          // Navigation menu
          Expanded(
            child: ListView(
              padding: const EdgeInsets.symmetric(horizontal: 12),
              children: menuItems.map((item) {
                final isActive = activeMenu == item.title;

              return Padding(
  padding: const EdgeInsets.only(bottom: 6),
  child: Material(
    color: Colors.transparent,
    child: ListTile(
      selected: isActive,
      selectedTileColor: AppColors.primaryBlue,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(8),
      ),
      leading: Icon(item.icon, color: Colors.white),
      title: Text(
        item.title,
        style: TextStyle(
          color: Colors.white,
          fontSize: 14,
          fontWeight: isActive ? FontWeight.w600 : FontWeight.w400,
        ),
      ),
      onTap: () => onMenuSelected(item.title),
    ),
  ),
);
              }).toList(),
            ),
          ),

          // Footer
          const Padding(
            padding: EdgeInsets.all(20),
            child: Text(
              'PresensiQ v1.0',
              style: TextStyle(
                color: Colors.white60,
                fontSize: 12,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class SidebarMenuItem {
  final String title;
  final IconData icon;

  const SidebarMenuItem({
    required this.title,
    required this.icon,
  });
}
