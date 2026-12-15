class Shop {
  const Shop({
    required this.id,
    required this.shopName,
    required this.ownerName,
    required this.commercialRegisterNumber,
    required this.verificationStatus,
    this.reviewNotes,
  });

  final int id;
  final String shopName;
  final String ownerName;
  final String commercialRegisterNumber;
  final String verificationStatus;
  final String? reviewNotes;

  factory Shop.fromJson(Map<String, dynamic> json) => Shop(
        id: json['id'] as int,
        shopName: json['shop_name']?.toString() ?? '',
        ownerName: json['owner_name']?.toString() ?? '',
        commercialRegisterNumber:
            json['commercial_register_number']?.toString() ?? '',
        verificationStatus:
            json['verification_status']?.toString() ?? 'pending',
        reviewNotes: json['review_notes']?.toString(),
      );
}

class User {
  const User({
    required this.id,
    required this.fullName,
    required this.email,
    required this.userType,
    required this.isVerified,
    this.identityStatus = 'unsubmitted',
    this.nationalIdMasked,
    this.phoneNumber,
    this.shop,
  });

  final int id;
  final String fullName;
  final String email;
  final String userType;
  final bool isVerified;
  final String? phoneNumber;
  final String identityStatus;
  final String? nationalIdMasked;
  final Shop? shop;

  bool get isIdentityVerified => identityStatus == 'verified';

  bool get isIdentityPending => identityStatus == 'pending';

  bool get isShopOwner => userType == 'shop_owner';

  factory User.fromJson(Map<String, dynamic> json) => User(
        id: json['id'] as int,
        fullName: json['full_name']?.toString() ?? '',
        email: json['email']?.toString() ?? '',
        userType: json['user_type']?.toString() ?? 'individual',
        isVerified: json['is_verified'] == true,
        identityStatus: json['identity_status']?.toString() ?? 'unsubmitted',
        nationalIdMasked: json['national_id_masked']?.toString(),
        phoneNumber: json['phone_number']?.toString(),
        shop: json['shop'] is Map<String, dynamic>
            ? Shop.fromJson(json['shop'] as Map<String, dynamic>)
            : null,
      );
}

class ImeiEntry {
  const ImeiEntry({required this.type, required this.value});

  final String type;
  final String value;

  factory ImeiEntry.fromJson(Map<String, dynamic> json) => ImeiEntry(
        type: json['type']?.toString() ?? 'imei1',
        value: json['value']?.toString() ?? '',
      );
}

class Device {
  const Device({
    required this.id,
    required this.brand,
    required this.model,
    required this.status,
    this.color,
    this.imeis = const [],
    this.registeredAt,
  });

  final int id;
  final String brand;
  final String model;
  final String status;
  final String? color;
  final List<ImeiEntry> imeis;
  final String? registeredAt;

  String get title => '$brand $model';

  String? get imei => imeis.isEmpty ? null : imeis.first.value;

  factory Device.fromJson(Map<String, dynamic> json) => Device(
        id: json['id'] as int,
        brand: json['brand']?.toString() ?? '',
        model: json['model']?.toString() ?? '',
        status: json['status']?.toString() ?? 'clean',
        color: json['color']?.toString(),
        imeis: (json['imeis'] as List<dynamic>? ?? const [])
            .whereType<Map<String, dynamic>>()
            .map(ImeiEntry.fromJson)
            .toList(),
        registeredAt: json['registered_at']?.toString(),
      );
}

class OwnershipEntry {
  const OwnershipEntry({
    required this.id,
    required this.ownerFullName,
    required this.startedAt,
    this.ownerNationalId,
    this.transactionId,
    this.endedAt,
  });

  final int id;
  final String ownerFullName;
  final String? ownerNationalId;
  final int? transactionId;
  final String? startedAt;
  final String? endedAt;

  bool get isCurrent => endedAt == null;

  factory OwnershipEntry.fromJson(Map<String, dynamic> json) => OwnershipEntry(
        id: json['id'] as int,
        ownerFullName: json['owner_full_name']?.toString() ?? '',
        ownerNationalId: json['owner_national_id_or_passport']?.toString(),
        transactionId: json['transaction_id'] as int?,
        startedAt: json['started_at']?.toString(),
        endedAt: json['ended_at']?.toString(),
      );
}

class SaleTransaction {
  const SaleTransaction({
    required this.id,
    required this.status,
    required this.buyerFullName,
    required this.holdingHours,
    this.device,
    this.buyerPhone,
    this.salePrice,
    this.holdingExpiresAt,
    this.completedAt,
    this.cancelledAt,
    this.cancellationReason,
    this.createdAt,
  });

  final int id;
  final String status;
  final String buyerFullName;
  final String? buyerPhone;
  final String? salePrice;
  final int holdingHours;
  final String? holdingExpiresAt;
  final String? completedAt;
  final String? cancelledAt;
  final String? cancellationReason;
  final String? createdAt;
  final Device? device;

  factory SaleTransaction.fromJson(Map<String, dynamic> json) =>
      SaleTransaction(
        id: json['id'] as int,
        status: json['status']?.toString() ?? 'pending',
        buyerFullName: json['buyer_full_name']?.toString() ?? '',
        buyerPhone: json['buyer_phone']?.toString(),
        salePrice: json['sale_price']?.toString(),
        holdingHours: (json['holding_hours'] as num?)?.toInt() ?? 72,
        holdingExpiresAt: json['holding_expires_at']?.toString(),
        completedAt: json['completed_at']?.toString(),
        cancelledAt: json['cancelled_at']?.toString(),
        cancellationReason: json['cancellation_reason']?.toString(),
        createdAt: json['created_at']?.toString(),
        device: json['device'] is Map<String, dynamic>
            ? Device.fromJson(json['device'] as Map<String, dynamic>)
            : null,
      );
}

class TheftReportItem {
  const TheftReportItem({
    required this.id,
    required this.status,
    required this.incidentDetails,
    this.device,
    this.policeReportNumber,
    this.createdAt,
    this.resolutionNotes,
  });

  final int id;
  final String status;
  final String incidentDetails;
  final String? policeReportNumber;
  final String? createdAt;
  final String? resolutionNotes;
  final Device? device;

  factory TheftReportItem.fromJson(Map<String, dynamic> json) =>
      TheftReportItem(
        id: json['id'] as int,
        status: json['status']?.toString() ?? 'active',
        incidentDetails: json['incident_details']?.toString() ?? '',
        policeReportNumber: json['police_report_number']?.toString(),
        createdAt: json['created_at']?.toString(),
        resolutionNotes: json['resolution_notes']?.toString(),
        device: json['device'] is Map<String, dynamic>
            ? Device.fromJson(json['device'] as Map<String, dynamic>)
            : null,
      );
}

class AppNotice {
  const AppNotice({
    required this.id,
    required this.title,
    required this.body,
    required this.type,
    this.readAt,
    this.createdAt,
  });

  final int id;
  final String title;
  final String body;
  final String type;
  final String? readAt;
  final String? createdAt;

  bool get isUnread => readAt == null;

  factory AppNotice.fromJson(Map<String, dynamic> json) => AppNotice(
        id: json['id'] as int,
        title: json['title']?.toString() ?? '',
        body: json['body']?.toString() ?? '',
        type: json['type']?.toString() ?? 'general',
        readAt: json['read_at']?.toString(),
        createdAt: json['created_at']?.toString(),
      );
}

class LookupResult {
  const LookupResult({
    required this.imei,
    required this.status,
    required this.message,
    this.ownerName,
    this.brand,
    this.model,
    this.registeredAt,
  });

  final String imei;
  final String status;
  final String message;
  final String? ownerName;
  final String? brand;
  final String? model;
  final String? registeredAt;

  factory LookupResult.fromJson(Map<String, dynamic> json) {
    final device = json['device'];

    return LookupResult(
      imei: json['imei']?.toString() ?? '',
      status: json['status']?.toString() ?? 'unregistered',
      message: json['message']?.toString() ?? '',
      ownerName: json['owner_name']?.toString(),
      brand:
          device is Map<String, dynamic> ? device['brand']?.toString() : null,
      model:
          device is Map<String, dynamic> ? device['model']?.toString() : null,
      registeredAt: device is Map<String, dynamic>
          ? device['registered_at']?.toString()
          : null,
    );
  }
}
