import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/auth_controller.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../widgets/common.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthController>();
    final user = auth.user;

    if (user == null) {
      return const Center(child: CircularProgressIndicator());
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('حسابي'),
        actions: [
          IconButton(
            tooltip: 'تحديث البيانات',
            onPressed: () async {
              try {
                await auth.refreshProfile();
                if (!context.mounted) return;
                showSuccessSnack(context, 'تم تحديث بيانات الحساب.');
              } on ApiException catch (error) {
                if (!context.mounted) return;
                showErrorSnack(context, error.message);
              }
            },
            icon: const Icon(Icons.refresh_rounded),
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
        children: [
          Container(
            padding: const EdgeInsets.all(22),
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(AppRadii.xxl),
              gradient: AppGradients.hero,
              border: Border.all(color: AppColors.deepLine),
              boxShadow: AppShadows.floating,
            ),
            child: Stack(
              children: [
                Positioned(
                  top: -70,
                  left: -50,
                  child: IgnorePointer(
                    child: Container(
                      width: 170,
                      height: 170,
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        gradient: RadialGradient(
                          colors: [
                            AppColors.glow.withOpacity(0.16),
                            AppColors.glow.withOpacity(0),
                          ],
                        ),
                      ),
                    ),
                  ),
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'MOUTHOQ / ACCOUNT',
                      style: AppText.latinTag.copyWith(color: Colors.white24),
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Container(
                          width: 56,
                          height: 56,
                          decoration: BoxDecoration(
                            color: Colors.white.withOpacity(0.12),
                            borderRadius: BorderRadius.circular(AppRadii.md),
                            border: Border.all(
                                color: Colors.white.withOpacity(0.16)),
                          ),
                          child: const Icon(Icons.person_rounded,
                              color: Colors.white, size: 27),
                        ),
                        const SizedBox(width: 14),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                user.fullName,
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                                style: const TextStyle(
                                  fontSize: 17,
                                  fontWeight: FontWeight.w800,
                                  color: Colors.white,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                user.email,
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                                style: const TextStyle(
                                    fontSize: 11.5, color: Colors.white70),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(width: 8),
                        Container(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 11, vertical: 6),
                          decoration: BoxDecoration(
                            color: Colors.white.withOpacity(0.10),
                            borderRadius: BorderRadius.circular(AppRadii.pill),
                            border: Border.all(
                                color: Colors.white.withOpacity(0.16)),
                          ),
                          child: Text(
                            user.isVerified ? 'موثّق' : 'قيد التوثيق',
                            style: const TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w700,
                              color: AppColors.glow,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          const SectionTitle(
            'بيانات الحساب',
            subtitle: 'البيانات التي يعتمد عليها سجل الملكية.',
          ),
          const SizedBox(height: 10),
          AppCard(
            child: Column(
              children: [
                InfoRow('نوع الحساب', userTypeLabel(user.userType)),
                const Divider(height: 18),
                InfoRow(
                  'توثيق الهوية',
                  identityStatusLabel(user.identityStatus),
                  valueColor: switch (user.identityStatus) {
                    'verified' => AppColors.success,
                    'rejected' => AppColors.danger,
                    _ => AppColors.warning,
                  },
                ),
                if (user.nationalIdMasked != null) ...[
                  const Divider(height: 18),
                  InfoRow('رقم الوثيقة', user.nationalIdMasked!),
                ],
                const Divider(height: 18),
                InfoRow('رقم الجوال', user.phoneNumber ?? 'غير مسجل'),
              ],
            ),
          ),
          if (user.shop != null) ...[
            const SizedBox(height: 18),
            const SectionTitle(
              'الملف التجاري',
              subtitle: 'يُراجع من الجهة المختصة قبل اعتماد المحل.',
            ),
            const SizedBox(height: 12),
            AppCard(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        width: 40,
                        height: 40,
                        decoration: BoxDecoration(
                          color: AppColors.mint,
                          borderRadius: BorderRadius.circular(AppRadii.sm),
                        ),
                        child: const Icon(Icons.storefront_rounded,
                            color: AppColors.primary, size: 20),
                      ),
                      const SizedBox(width: 11),
                      Expanded(
                        child: Text(
                          user.shop!.shopName,
                          style: const TextStyle(
                            fontWeight: FontWeight.w700,
                            fontSize: 14.5,
                            color: AppColors.deep,
                          ),
                        ),
                      ),
                      StatusChip(user.shop!.verificationStatus),
                    ],
                  ),
                  const SizedBox(height: 10),
                  const Divider(),
                  InfoRow('السجل التجاري', user.shop!.commercialRegisterNumber),
                  if (user.shop!.reviewNotes != null)
                    Padding(
                      padding: const EdgeInsets.only(top: 8),
                      child: InfoBanner.warning(text: user.shop!.reviewNotes!),
                    ),
                ],
              ),
            ),
          ],
          const SizedBox(height: 22),
          OutlinedButton.icon(
            onPressed: () async {
              final confirmed = await showDialog<bool>(
                context: context,
                builder: (context) => AlertDialog(
                  title: const Text('تسجيل الخروج'),
                  content: const Text('سيتم حذف جلسة الدخول من هذا الجهاز.'),
                  actions: [
                    TextButton(
                      onPressed: () => Navigator.of(context).pop(false),
                      child: const Text('رجوع'),
                    ),
                    FilledButton(
                      onPressed: () => Navigator.of(context).pop(true),
                      child: const Text('خروج'),
                    ),
                  ],
                ),
              );

              if (confirmed == true) await auth.logout();
            },
            icon: const Icon(Icons.logout_rounded,
                color: AppColors.danger, size: 19),
            style: OutlinedButton.styleFrom(
              side: BorderSide(color: AppColors.danger.withOpacity(0.30)),
            ),
            label: const Text('تسجيل الخروج',
                style: TextStyle(color: AppColors.danger)),
          ),
          const SizedBox(height: 14),
          const Text(
            'موثوق — سجل ملكية الأجهزة. النسخة 1.0.0',
            textAlign: TextAlign.center,
            style: TextStyle(fontSize: 11.5, color: AppColors.muted),
          ),
        ],
      ),
    );
  }
}
