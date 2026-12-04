
import 'package:flutter/material.dart';

import '../../core/theme/app_colors.dart';
import '../../core/theme/app_text_styles.dart';

class AppTopbar extends StatelessWidget {
  final String pageTitle;
  final String userName;
  final String userRole;

  const AppTopbar({
    super.key,
    required this.pageTitle,
    required this.userName,
    required this.userRole,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      height: 72,
      padding: const EdgeInsets.symmetric(horizontal: 28),
      decoration: const BoxDecoration(
        color: AppColors.surface,
        border: Border(
          bottom: BorderSide(color: AppColors.border),
        ),
      ),
      child: Row(
        children: [
          // Page title
          Expanded(
            child: Text(
              pageTitle,
              style: AppTextStyles.headingSmall,
              overflow: TextOverflow.ellipsis,
            ),
          ),

          // Notification
          IconButton(
            onPressed: () {},
            tooltip: 'Notifikasi',
            icon: const Icon(
              Icons.notifications_none_rounded,
              color: AppColors.neutral,
            ),
          ),

          const SizedBox(width: 16),

          // User profile
          CircleAvatar(
            radius: 18,
            backgroundColor: AppColors.lightBlue,
            child: Text(
              userName.isNotEmpty
                  ? userName[0].toUpperCase()
                  : 'U',
              style: const TextStyle(
                color: AppColors.primaryBlue,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),

          const SizedBox(width: 10),

          // User information
          Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                userName,
                style: const TextStyle(
                  color: AppColors.textPrimary,
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                ),
              ),
              Text(
                userRole,
                style: const TextStyle(
                  color: AppColors.neutral,
                  fontSize: 11,
                ),
              ),
            ],
          ),

          const SizedBox(width: 8),
        ],
      ),
    );
  }
}
